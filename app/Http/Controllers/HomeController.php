<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\TrendingTopics;
use App\Models\ViewEvents;
use App\Models\ViewSpeaker;
use App\Models\ViewTrendingTopics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
      /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $speakers = [
            [
                'name' => 'Yogi Indra Gunawan',
                'role' => 'Speaker',
                'image' => 'team-member/member-1.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Fadli H',
                'role' => 'Speaker',
                'image' => 'team-member/member-2.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Jaka Purwanto',
                'role' => 'Speaker',
                'image' => 'team-member/member-3.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-4.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ]
        ];

        $trendingTopics = ViewTrendingTopics::orderBy('views', 'desc')
            ->limit(3)
            ->get();

        $terpopuler = Event::select('event_name', DB::raw('COUNT(*) as total_count'))
            ->where('is_package_program', true)
            ->whereNull('user_reservation_id')
            ->groupBy('event_name')
            ->orderByDesc('total_count')
            ->orderBy('event_name', 'asc')
            ->limit(4)
            ->pluck('event_name');
        
        $terbaru = Event::select('event_name')
            ->where('is_package_program', true)
            ->whereNull('user_reservation_id')
            ->orderByDesc('created_at')
            ->limit(4)
            ->pluck('event_name');
        
        $eventTerpopuler = ViewEvents::whereIn('event_name', $terpopuler)
            ->where('is_package_program', true)
            ->whereNull('user_reservation_id')
            ->get();

        $eventTerbaru = ViewEvents::whereIn('event_name', $terbaru)
            ->where('is_package_program', true)
            ->whereNull('user_reservation_id')
            ->orderByDesc('reservation_date')
            ->get();

        $dataTerpopuler = [];
        foreach($eventTerpopuler as $event) {
            if (!isset($dataTerpopuler[$event->event_id])) {
                $dataTerpopuler[$event->event_id] = $event;
            }
        }

        $dataTerbaru = [];
        foreach($eventTerbaru as $event) {
            if (!isset($dataTerbaru[$event->event_id])) {
                $dataTerbaru[$event->event_id] = $event;
            }
        }

        $events = [
            [
                'category' => 'terpopuler',
                'data' => $dataTerpopuler,
            ],
            [
                'category' => 'terbaru',
                'data' => $dataTerbaru, 
            ],
        ];

        return view('Pages/home',compact(
            'speakers',
            'events',
            'trendingTopics'
        ));
    }
    /**
     * Show the application About.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function aboutUs()
    {
        $speakers = [
            [
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-1.jpg',
                'facebook' => '#',
                'instagram' => 'https://www.instagram.com/muhajir.shiddiq.af',
                'twitter' => '#',
                'linkedin' => 'https://www.linkedin.com/in/muhajir-shiddiq-9bb74517a'
            ],[
                'name' => 'Ferdian Adhi',
                'role' => 'Speaker',
                'image' => 'team-member/member-2.jpg',
                'facebook' => '',
                'instagram' => 'https://www.instagram.com/muhajir.shiddiq.af',
                'twitter' => '#',
                'linkedin' => 'https://www.linkedin.com/in/muhajir-shiddiq-9bb74517a'
            ],[
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-3.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-4.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-5.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-6.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-7.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-8.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-9.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ],[
                'name' => 'Muhajir Shiddiq',
                'role' => 'Speaker',
                'image' => 'team-member/member-10.jpg',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#'
            ]
        ];
        return view('Pages/about', compact('speakers'));
    }

    public function trendingDetail($slug) {
        $detail = ViewTrendingTopics::where('trending_slug', $slug)->first();
        $updateViews = TrendingTopics::where('slug', $slug)->first();
        $relatedSpeakers = ViewSpeaker::where('topic_names', 'like', '%' . $detail->topic_name . '%')
            ->limit(6)
            ->get();

        if ($updateViews) {
            $updateViews->increment('views');
            return view('Pages/trending-detail', compact('detail', 'relatedSpeakers'));
        }

        // Jika artikel tidak ditemukan, arahkan ke halaman 404
        abort(404, 'Artikel tidak ditemukan');
    }

    public function login() {
        $test = "";
        return view('Pages/login', compact('test'));
    }

    public function register() {
        $test = "";
        return view('Pages/register', compact('test'));
    }

    public function profile() {
        $test = "";
        return view('Pages/profile', compact('test'));
    }

    public function bookSpeaker() {
        return view('Pages/book-speaker');
    }

    /**
     * Show the application Contact.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function Contacts()
    {
        return view('Pages/Contact');
    }


    /**
     * Show the application FAQ.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function FAQ()
    {
        return view('Pages/FAQ');
    }

}
