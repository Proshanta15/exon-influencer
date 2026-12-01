<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfluencerComment extends Model
{
    //
    protected $fillable = [
        'influencer_id',
        'comment',
    ];

    public function influencer()
    {
        return $this->belongsTo(Influencer::class);
    }
}
