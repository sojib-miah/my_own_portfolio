<?php

namespace App\Models;

use App\Models\Concerns\PortfolioContent;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use PortfolioContent;

    public const CATEGORIES = ['Web apps', 'Websites', 'Front-end apps', 'Practice'];

    public const BANGLA = ['title', 'role', 'summary', 'highlights', 'body'];

    protected $guarded = [];

    protected $casts = [
        'bn' => 'array',
        'stack' => 'array',
        'highlights' => 'array',
        'models' => 'array',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'started_on' => 'date:Y-m-d',
        'pushed_on' => 'date:Y-m-d',
    ];
}
