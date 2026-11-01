<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'form_type',
        'full_name',
        'email',
        'phone',
        'programme_interest',
        'message',
    ];
}
