<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrequalificationApplication extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'prequalification_applications';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'companyName',
        'contactPerson',
        'email',
        'category',
        'status',
    ];

    /**
     * Get the documents for the prequalification application.
     */
    public function documents()
    {
        return $this->hasMany(ApplicationDocument::class);
    }
}