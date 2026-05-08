<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'category',
        'premium',
        'coverage',
        'claim_ratio',
        'benefits',
        'icon'
    ];

    public function policies()
    {
        return $this->hasMany(Policy::class);
    }
}
