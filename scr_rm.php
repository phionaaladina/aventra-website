<?php
// JS: drop the tabs behaviour
$file = 'resources/js/app.js';
$s = file_get_contents($file);
$start = strpos($s, "\n// Travel services tabs:");
$endMarker = "    select(current);\n});\n";
$end = strpos($s, $endMarker, $start);
if ($start === false || $end === false) { fwrite(STDERR, "js marker\n"); exit(1); }
$s = substr($s, 0, $start)."\n".substr($s, $end + strlen($endMarker));
$s = str_replace("    ['.card, .programme-tile, .destination-card, .trip-tile, .service-tabs', 'reveal-zoom'],", "    ['.card, .programme-tile, .destination-card, .trip-tile', 'reveal-zoom'],", $s, $r);
file_put_contents($file, $s);

// CSS: replace the tabs styles with the services grid
$file = 'resources/css/app.css';
$s = file_get_contents($file);
$a = strpos($s, "    /* Home travel services: text tabs");
$b = strpos($s, "\n    /* Home Popular Trips:");
if ($a === false || $b === false) { fwrite(STDERR, "css marker\n"); exit(1); }
$grid = "    /* Home travel services: all six services at once as photo tiles (tile styles are shared with Popular Trips below) */\n"
    ."    .service-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); grid-auto-rows: 320px; gap: 18px; }\n"
    ."    @media (max-width: 1023px) { .service-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); grid-auto-rows: 280px; } }\n"
    ."    @media (max-width: 639px) { .service-grid { grid-template-columns: 1fr; grid-auto-rows: 270px; gap: 14px; } }\n";
$s = substr($s, 0, $a).$grid.substr($s, $b);
$s = preg_replace("/@keyframes pane-photo-in \{\n[^}]*\}\n\n@keyframes pane-text-in \{\n[^}]*\}\n\n/", '', $s, 1, $k);
file_put_contents($file, $s);
echo "$r $k\n";
