<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [

        'company_name',
        'logo',
        'favicon',
        'email',
        'phone',
        'address',
        'home_tittle',
        'home_description',
        'aboutus_tittle',
        'aboutus_discription',
        'products_tittle',
        'products_discription',
        'oem_manufacturing_tittle',
        'oem_manufacturing_discription',
        'manufacturing_process_tittle',
        'manufacturing_process_discription',
        'gallery_tittle',
        'gallery_discription',
        'export_markets_tittle',
        'export_markets_discription',
        'contact_tittle',
        'contact_discription',

    ];
}