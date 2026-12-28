<?php

namespace App\Models;

use App\Models\Concerns\PortfolioContent;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use PortfolioContent;

    public const BANGLA = ['name', 'job_title', 'headline', 'intro', 'about', 'location'];

    protected $guarded = [];

    protected $casts = ['bn' => 'array'];
}
