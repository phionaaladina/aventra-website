<?php

namespace App\Models;

use Database\Factories\EnquiryReplyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An email reply sent to an enquirer from the admin.
 */
class EnquiryReply extends Model
{
    /** @use HasFactory<EnquiryReplyFactory> */
    use HasFactory;

    protected $fillable = [
        'enquiry_id',
        'user_id',
        'subject',
        'body',
    ];

    /**
     * @return BelongsTo<Enquiry, $this>
     */
    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(Enquiry::class);
    }

    /**
     * The admin who sent the reply.
     *
     * @return BelongsTo<User, $this>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
