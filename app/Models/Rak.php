<?php

namespace App\Models;

use App\Models\Level;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rak extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }
}
