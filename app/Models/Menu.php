<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    //

    // protected $protected = '';
    protected $fillable = [
        'id', // Add 'id' to the fillable attributes
        'name',
        'resep',
        'id_category'
    ];
}
