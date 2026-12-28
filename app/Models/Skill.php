<?php

namespace App\Models;

use App\Models\Concerns\PortfolioContent;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use PortfolioContent;

    public const BANGLA = ['name', 'category'];

    protected $guarded = [];

    protected $casts = ['bn' => 'array', 'is_published' => 'boolean'];
}
