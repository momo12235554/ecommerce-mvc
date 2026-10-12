<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produits';

    protected $primaryKey = 'id_p';

    protected $fillable = [
        'type_p',
        'designation_p',
        'prix_ht',
        'date_in',
        'times_in',
        'stock_p',
        'ppromo',
        'image_p',
    ];
}