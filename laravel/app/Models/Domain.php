<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Domain extends Model
{
    use SoftDeletes;

    const DISABLE = 1;
    const ACTIVE = 2;
    protected $fillable = [
        'id',
        'url',
        'status'
    ];

    public function tags()
    {
        return $this->hasMany(Tag::class);
    }
}
