<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class TagVideo extends Pivot
{
    use SoftDeletes;

    protected $table = 'tags_videos';

    protected $dates = ['deleted_at'];
}
