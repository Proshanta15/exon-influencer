<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Influencer extends Model
{
    //
    protected $fillable = [
        'category_name',
        'image',
        'name',
        'instagram_name',
        'instagram_url_link',
        'video_url',
        'date',
    ];

    public function comments()
    {
        return $this->hasMany(InfluencerComment::class);
    }

    public function products()
    {
        return $this->hasMany(InfluencerProduct::class);
    }
}
