<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kuantitas extends Model
{
    use SoftDeletes;

    protected  $guarded = ['id'];

    public function produk()
    {
        return $this->hasMany(Product::class);
    }
}
