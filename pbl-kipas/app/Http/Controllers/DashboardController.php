<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $fans = $user->fans()
            ->with('setting')
            ->get();

        $totalFans = $fans->count();

        $runningFans = $fans->where('status', 'Menyala')->count();

        $offFans = $totalFans - $runningFans;

        return view('dashboard.index', compact(
            'fans',
            'totalFans',
            'runningFans',
            'offFans'
        ));
    }
}
