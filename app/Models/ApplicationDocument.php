<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'prequalification_application_id',
        'document_type',
        'file_name',
        'path',
    ];

    /**
     * Get the application that owns the document.
     */
    public function application()
    {
        return $this->belongsTo(PrequalificationApplication::class);
    }
}