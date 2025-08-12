<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
{
    $user = Auth::user();
    
    return view('dashboard', [
        'totalTasks' => $user->tasks()->count(),
        'recentTasks' => $user->tasks()
                            ->with('user')
                            ->orderBy('due_date', 'asc')
                            ->limit(2) // Show only 2 recent tasks
                            ->get(),
        'chartData' => $this->generateChartData($user)
    ]);
}

    protected function generateChartData($user)
    {
        $data = [];
        $labels = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->format('M Y');
            
            $data[] = $user->tasks()
                        ->where('status', Task::STATUS_COMPLETED)
                        ->whereMonth('updated_at', $month->month)
                        ->whereYear('updated_at', $month->year)
                        ->count();
        }
        
        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}