<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['full_name', 'email', 'phone', 'package', 'website_url', 'message', 'status', 'scheduled_date', 'advance_percentage'])]
class ContactRequest extends Model
{
    /** @use HasFactory<ContactRequest> */
    use HasFactory;

    protected $table = 'contact_requests';
}
