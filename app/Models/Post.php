<?php

namespace App\Models;

use App\Models\Concerns\PortfolioContent;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use PortfolioContent;

    public const BANGLA = ['title', 'excerpt', 'body'];

    protected $guarded = [];

    protected $casts = ['bn' => 'array', 'is_published' => 'boolean', 'published_on' => 'date:Y-m-d'];
}
