<?php

namespace App\Cms;

/**
 * Makes an MP4 start playing straight away on the website ("fast start"), without re-encoding it.
 *
 * Phones and many editing apps save the video's index (the "moov" box) at the end of the file. A browser cannot show
 * a single frame until it has that index, so it has to download the whole video first. This moves the index to the
 * front and corrects the positions stored in it, so the video plays while the rest is still downloading.
 * Written in plain PHP because shared hosting (cPanel) has no ffmpeg.
 */
class VideoFastStart
{
    /**
     * Boxes inside "moov" that lead down to the chunk position tables ("stco" / "co64").
     */
    private const CONTAINERS = ['moov', 'trak', 'mdia', 'minf', 'stbl'];

    /**
     * Rewrites the file in place when its index comes after the video data.
     *
     * @return bool Whether the file was changed (false when it was already fast-start or could not be safely changed).
     */
    public static function apply(string $path): bool
    {
        $boxes = self::topLevelBoxes($path);
        if ($boxes === null) {
            return false;
        }

        $types = array_column($boxes, 'type');
        $moovIndex = array_search('moov', $types, true);
        $mdatIndex = array_search('mdat', $types, true);
        // Already fast-start, not a plain MP4, or a streaming (fragmented / compressed-index) file: leave it alone
        if ($moovIndex === false || $mdatIndex === false || $moovIndex < $mdatIndex || in_array('moof', $types, true)) {
            return false;
        }

        $moov = $boxes[$moovIndex];
        $moovData = file_get_contents($path, false, null, $moov['offset'], $moov['size']);
        if ($moovData === false || strlen($moovData) !== $moov['size'] || str_contains($moovData, 'cmov')) {
            return false;
        }

        // Everything after the index's new spot moves forward by the index's size
        $moovData = self::shiftChunkOffsets($moovData, 0, strlen($moovData), $moov['size']);
        if ($moovData === null) {
            return false;
        }

        // New order: "ftyp" (when first), then the index, then every other box as before
        $insertAt = $types[0] === 'ftyp' ? 1 : 0;
        $order = array_values(array_filter($boxes, fn (array $box): bool => $box['type'] !== 'moov'));

        return self::write($path, $order, $insertAt, $moovData);
    }

    /**
     * Whether the file's index comes after the video data (so it would only play once fully downloaded).
     */
    public static function needsFix(string $path): bool
    {
        $types = array_column(self::topLevelBoxes($path) ?? [], 'type');
        $moovIndex = array_search('moov', $types, true);
        $mdatIndex = array_search('mdat', $types, true);

        return $moovIndex !== false && $mdatIndex !== false && $moovIndex > $mdatIndex;
    }

    /**
     * @return list<array{type: string, offset: int, size: int}>|null
     */
    private static function topLevelBoxes(string $path): ?array
    {
        $handle = @fopen($path, 'rb');
        if ($handle === false) {
            return null;
        }

        $fileSize = filesize($path);
        $boxes = [];
        $offset = 0;
        while ($offset + 8 <= $fileSize) {
            fseek($handle, $offset);
            $header = fread($handle, 16);
            if ($header === false || strlen($header) < 8) {
                break;
            }
            $size = unpack('N', substr($header, 0, 4))[1];
            $type = substr($header, 4, 4);
            if ($size === 1) {
                if (strlen($header) < 16) {
                    break;
                }
                $size = unpack('J', substr($header, 8, 8))[1];
            } elseif ($size === 0) {
                $size = $fileSize - $offset;
            }
            if ($size < 8 || $offset + $size > $fileSize) {
                fclose($handle);

                return null;
            }
            $boxes[] = ['type' => $type, 'offset' => $offset, 'size' => $size];
            $offset += $size;
        }
        fclose($handle);

        return $boxes === [] ? null : $boxes;
    }

    /**
     * Adds $shift to every chunk position in the "stco" / "co64" tables found between $start and $end.
     */
    private static function shiftChunkOffsets(string $data, int $start, int $end, int $shift): ?string
    {
        $offset = $start;
        while ($offset + 8 <= $end) {
            $size = unpack('N', substr($data, $offset, 4))[1];
            $type = substr($data, $offset + 4, 4);
            $headerSize = 8;
            if ($size === 1) {
                $size = unpack('J', substr($data, $offset + 8, 8))[1];
                $headerSize = 16;
            } elseif ($size === 0) {
                $size = $end - $offset;
            }
            if ($size < $headerSize || $offset + $size > $end) {
                return null;
            }

            if (in_array($type, self::CONTAINERS, true)) {
                $data = self::shiftChunkOffsets($data, $offset + $headerSize, $offset + $size, $shift);
                if ($data === null) {
                    return null;
                }
            } elseif ($type === 'stco' || $type === 'co64') {
                $is64 = $type === 'co64';
                $entryCount = unpack('N', substr($data, $offset + $headerSize + 4, 4))[1];
                $entrySize = $is64 ? 8 : 4;
                $tableStart = $offset + $headerSize + 8;
                if ($tableStart + $entryCount * $entrySize > $offset + $size) {
                    return null;
                }
                if ($entryCount > 0) {
                    $format = $is64 ? 'J' : 'N';
                    $positions = array_map(
                        fn (int $value): int => $value + $shift,
                        array_values(unpack("{$format}{$entryCount}", substr($data, $tableStart, $entryCount * $entrySize))),
                    );
                    // A 32-bit table cannot hold a position past 4 GB
                    if (! $is64 && max($positions) > 0xFFFFFFFF) {
                        return null;
                    }
                    $data = substr_replace($data, pack("{$format}*", ...$positions), $tableStart, $entryCount * $entrySize);
                }
            }

            $offset += $size;
        }

        return $data;
    }

    /**
     * Writes the reordered file beside the original, then swaps it in, so a failure never leaves a broken video.
     *
     * @param  list<array{type: string, offset: int, size: int}>  $boxes
     */
    private static function write(string $path, array $boxes, int $insertAt, string $moovData): bool
    {
        $temporaryPath = $path.'.faststart';
        $source = fopen($path, 'rb');
        $target = fopen($temporaryPath, 'wb');
        if ($source === false || $target === false) {
            return false;
        }

        $isWritten = true;
        foreach ($boxes as $index => $box) {
            if ($index === $insertAt) {
                $isWritten = $isWritten && fwrite($target, $moovData) === strlen($moovData);
            }
            fseek($source, $box['offset']);
            $isWritten = $isWritten && stream_copy_to_stream($source, $target, $box['size']) === $box['size'];
        }
        if ($insertAt >= count($boxes)) {
            $isWritten = $isWritten && fwrite($target, $moovData) === strlen($moovData);
        }
        fclose($source);
        fclose($target);

        if (! $isWritten || ! rename($temporaryPath, $path)) {
            @unlink($temporaryPath);

            return false;
        }

        return true;
    }
}
