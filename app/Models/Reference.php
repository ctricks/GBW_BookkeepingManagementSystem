<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reference extends Model
{
    protected $table = 'References';

    protected $fillable = [
        'Class','Module','Description','isActive'
    ];
}
