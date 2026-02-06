<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Field yang boleh diisi lewat mass assignment
    protected $fillable = [
        'type',
        'product',
        'price',
    ];
}
