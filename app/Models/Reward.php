<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'cost', 'stock', 'active', 'icon', 'color'];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }
}
