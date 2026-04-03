<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostalCodeModel extends Model
{
    use HasFactory;

    protected $table = 'ph_postalcode';

    protected $fillable = [
        'postal_regCode',
        'postal_provCode',
        'postal_citymunCode',
        'postal_code',
    ];
}
