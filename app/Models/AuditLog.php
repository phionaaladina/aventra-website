<?php

namespace App\Models;

use Database\Factories\AuditLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

/**
 * One line of the audit log: a sign-in, a change made in the admin, or an email the site sent.
 * Entries are only ever added (see App\Providers\AuditServiceProvider), never edited.
 */
class AuditLog extends Model
{
    /** @use HasFactory<AuditLogFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    /**
     * The kinds of entry, with the label shown in the admin.
     *
     * @var array<string, string>
     */
    public const EVENTS = [
        'signed_in' => 'Signed in',
        'signed_out' => 'Signed out',
        'sign_in_failed' => 'Failed sign-in',
        'password_reset_requested' => 'Password reset requested',
        'password_reset' => 'Password changed by reset link',
        'content_edited' => 'Website content edited',
        'enquiry_received' => 'Enquiry received',
        'enquiry_edited' => 'Enquiry edited',
        'enquiry_deleted' => 'Enquiry deleted',
        'enquiry_replied' => 'Enquiry replied to',
        'staff_added' => 'Staff account added',
        'staff_edited' => 'Staff account edited',
        'staff_deleted' => 'Staff account deleted',
        'email_sent' => 'Email sent',
    ];

    protected $fillable = [
        'user_id',
        'event',
        'description',
        'subject_type',
        'subject_id',
        'properties',
        'ip_address',
        'user_agent',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    /**
     * Add an entry for the signed-in person (if any) and the current request's IP address and browser.
     *
     * @param  array<string, mixed>  $properties
     */
    public static function record(string $event, string $description, ?Model $subject = null, array $properties = [], ?User $user = null): self
    {
        $request = app()->runningInConsole() ? null : request();

        return static::query()->create([
            'user_id' => ($user ?? auth()->user())?->getKey(),
            'event' => $event,
            'description' => Str::limit($description, 497),
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'properties' => $properties === [] ? null : $properties,
            'ip_address' => $request?->ip(),
            'user_agent' => $request === null ? null : Str::limit((string) $request->userAgent(), 252),
        ]);
    }

    /**
     * The staff member who did it (empty for visitors, failed sign-ins and automatic emails).
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * What it was done to: a page, an enquiry or a staff account.
     *
     * @return MorphTo<Model, $this>
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function eventLabel(): string
    {
        return self::EVENTS[$this->event] ?? Str::headline($this->event);
    }
}
