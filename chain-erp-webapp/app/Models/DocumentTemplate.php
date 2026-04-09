<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_code',
        'document_name',
        'company_name',
        'company_address',
        'company_contact',
        'opening_text',
        'closing_text',
        'signatory_name',
        'signatory_role',
        'kop_image',
        'ttd_image'
    ];
}
