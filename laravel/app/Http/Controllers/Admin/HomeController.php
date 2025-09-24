<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        // Video trong 15 ngày gần nhất (bao gồm hôm nay)
        $videoLabels = collect(range(15, 0))
            ->map(fn($i) => Carbon::now()->subDays($i)->format('d/m'));

        // Đếm số video theo từng ngày
        $videoData = collect(range(15, 0))
            ->map(fn($i) => Video::whereDate('created_at', Carbon::now()->subDays($i))->count());

        return view('admin.index', [
            'videoLabels' => $videoLabels->toJson(),
            'videoData'   => $videoData->toJson(),
        ]);
    }
}
