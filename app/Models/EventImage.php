<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventImage extends Model
{
    protected $table = 'event_images';

    protected $fillable = [
        'event_id',
        'image_path',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
