<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keahlian extends Model
{
    protected $fillable = [
        'nama',
        'singkatan',
        'deskripsi',
        'emoji',
        'icon',
    ];
}