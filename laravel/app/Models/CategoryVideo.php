<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoryVideo extends Pivot
{
    use SoftDeletes;

    protected $table = 'category_video';

    protected $dates = ['deleted_at'];
}
