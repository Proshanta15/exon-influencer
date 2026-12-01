<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfluencerProduct extends Model
{
    //
    protected $fillable = [
        'influencer_id',
        'product_image',
        'product_name',
        'product_url',
        'sku',
    ];

    public function influencer()
    {
        return $this->belongsTo(Influencer::class);
    }
}
