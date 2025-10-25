<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class first extends Model
{
    use HasFactory;
    protected $fillable = [
        'my_title',
        'my_description',
        'image'
    ];
}
