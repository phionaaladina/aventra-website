<?php

namespace App\Models;

use Database\Factories\EnquiryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enquiry extends Model
{
    /** @use HasFactory<EnquiryFactory> */
    use HasFactory;

    protected $fillable = [
        'form_type',
        'full_name',
        'email',
        'phone',
        'programme_interest',
        'message',
    ];

    /**
     * Email replies sent from the admin, newest first.
     *
     * @return HasMany<EnquiryReply, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(EnquiryReply::class)->latest();
    }

    /**
     * The enquirer's first name, for greetings ("Dear Jane").
     */
    public function firstName(): string
    {
        return str($this->full_name)->trim()->before(' ')->toString();
    }

    /**
     * The phone number in the form WhatsApp links need (digits only, Ugandan numbers given the 256 code).
     */
    public function whatsappNumber(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);

        if ($digits === '') {
            return null;
        }

        return str_starts_with($digits, '0') ? '256'.substr($digits, 1) : $digits;
    }
}
