<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Concern\LogsAction;

class Category extends Model
{
    use HasFactory, SoftDeletes, LogsAction;

    const ACTIVE = 2;
    const DISABLE = 1;

    protected $fillable = [
        'name',
        'description',
        'user_id',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $attributesToLog = [
        'name',
        'description',
        'status',
    ];

    public function videos() {
        return $this->belongsToMany(Video::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
