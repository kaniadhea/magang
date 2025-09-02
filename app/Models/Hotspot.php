<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotspot extends Model
{
    protected $table = 'hotspots';

    protected $fillable = [
        'title', 'type', 'yaw', 'pitch', 'info', 'sourceScene', 'targetScene'
    ];

    public function scene()
    {
        return $this->belongsTo(Scene::class, 'sourceScene');
    }

    public function targetScene()
    {
        return $this->belongsTo(Scene::class, 'targetScene');
    }
}
