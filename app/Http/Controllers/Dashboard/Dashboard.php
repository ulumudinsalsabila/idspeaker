<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Message;
use App\AdSense;
use App\Instagram;
use App\Models\Speaker;
use App\Models\Event;
use App\Models\Topic;
use App\Models\EventCategory;
use App\Models\ActivityLog;
use App\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Dashboard extends Controller
{
    /**
     * Show the application dashboard with stats and charts.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $reservationsCount = 0;
        try {
            $reservationsCount = Reservation::count();
        } catch (\Throwable $e) {
        }

        $stats = [
            'users'        => User::count(),
            'speakers'     => Speaker::count(),
            'packages'     => Event::where('is_package_program', true)->count(),
            'topics'       => Topic::count(),
            'categories'   => EventCategory::count(),
            'messages'     => Message::count(),
            'reservations' => $reservationsCount,
            'ads'          => AdSense::count(),
            'instagrams'   => Instagram::count(),
        ];

        $chartActivity = [];
        $chartUsers = [];
        $chartMessages = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartActivity[] = [
                'label'    => $date->format('M Y'),
                'speakers' => Speaker::whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
                'packages' => Event::where('is_package_program', true)->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
            ];
            $chartUsers[] = [
                'label' => $date->format('M Y'),
                'count' => User::whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
            ];
            $chartMessages[] = [
                'label' => $date->format('M Y'),
                'count' => Message::whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
            ];
        }

        $chartContentDistribution = [
            ['name' => __('Speakers'), 'value' => $stats['speakers'], 'color' => '#10b981'],
            ['name' => __('Packages'), 'value' => $stats['packages'], 'color' => '#3b82f6'],
            ['name' => __('Topics'), 'value' => $stats['topics'], 'color' => '#f59e0b'],
            ['name' => __('Categories'), 'value' => $stats['categories'], 'color' => '#8b5cf6'],
        ];

        $packagesByCategory = Event::where('is_package_program', true)
            ->join('tbl_event_category', 'tbl_event.event_category_id', '=', 'tbl_event_category.event_category_id')
            ->select('tbl_event_category.event_category_name as name', DB::raw('count(*) as count'))
            ->groupBy('tbl_event_category.event_category_id', 'tbl_event_category.event_category_name')
            ->orderByDesc('count')
            ->limit(6)
            ->get();

        $recentMessages = Message::with('User')->latest()->take(6)->get();
        $recentSpeakers = Speaker::latest()->take(5)->get(['speaker_id', 'speaker_name', 'profession', 'slug', 'created_at']);
        $recentPackages = Event::where('is_package_program', true)->latest()->take(5)->get(['event_id', 'event_name', 'slug', 'created_at']);
        $recentReservations = Event::with('status')->latest()->take(5)->get(['event_id', 'event_name', 'slug', 'status_id', 'created_at']);

        $pendingReservationsCount = 0;
        try {
            $requestedId = config('system.status.requested');
            if ($requestedId !== null) {
                $pendingReservationsCount = Event::where('status_id', $requestedId)->count();
            }
        } catch (\Throwable $e) {
        }

        $recentActivity = [];
        try {
            $recentActivity = ActivityLog::latest()->take(10)->get();
        } catch (\Throwable $e) {
        }

        return view('Dashboard.index', compact(
            'stats',
            'chartActivity',
            'chartUsers',
            'chartMessages',
            'chartContentDistribution',
            'packagesByCategory',
            'recentMessages',
            'recentSpeakers',
            'recentPackages',
            'recentReservations',
            'pendingReservationsCount',
            'recentActivity'
        ));
    }
}
