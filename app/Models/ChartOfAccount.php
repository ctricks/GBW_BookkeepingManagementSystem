<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    protected $table = 'chart_of_account';

    protected $fillable = [
        'AccountCode','AccountCategory','Description','NormalBalance','isActive'
    ];
}
