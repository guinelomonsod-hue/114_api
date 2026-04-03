<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerModel extends Model
{
    use HasFactory;

    protected $table= 't_customer';

    protected $fillable = [
        'cus_first_name',
        'cus_last_name',
        'cus_email',
        'cus_phone_number',
        'cus_region',
        'cus_province',
        'cus_citymun',
        'cus_brgy',
        'cus_postal_code',
        'cus_country',
    ];
}
