<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class task extends Model
{
    protected $fillable = ['name','description']; // proteção do sistema contra dados em massa/ocultos
}
