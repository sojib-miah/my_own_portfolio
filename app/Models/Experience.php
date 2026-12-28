<?php

namespace App\Models;

use App\Models\Concerns\PortfolioContent;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use PortfolioContent;

    public const BANGLA = ['title', 'organisation', 'period', 'points'];

    protected $guarded = [];

    protected $casts = ['bn' => 'array', 'points' => 'array', 'is_published' => 'boolean'];
}
