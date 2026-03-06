<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Speaker;
use App\Models\TrendingTopics;
use App\Models\ViewEvents;
use App\Models\ViewSpeaker;
use App\Models\ViewTrendingTopics;
use App\Models\Category;
use App\Models\Topic;
use App\Models\AboutMain;
use App\Models\AboutStory;
use App\Models\AboutTestimonial;
use App\Models\Article;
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
        $speakersFromDb = Speaker::inRandomOrder()->limit(4)->get();
        $speakers = $speakersFromDb->map(function ($s) {
            $img = $s->img_speaker && trim($s->img_speaker) !== '' ? $s->img_speaker : 'images/default-avatar.png';
            $link = function ($url) {
                if (!$url || trim($url) === '') return '#';
                return preg_match('#^https?://#i', $url) ? $url : 'https://' . ltrim($url, '/');
            };
            return [
                'name' => $s->speaker_name,
                'role' => $s->profession ?? 'Speaker',
                'image' => $img,
                'slug' => $s->slug,
                'facebook' => $link($s->facebook),
                'instagram' => $link($s->instagram),
                'twitter' => $link($s->twitter),
                'linkedin' => $link($s->linkedin),
            ];
        })->toArray();

        $trendingTopics = ViewTrendingTopics::orderBy('views', 'desc')
            ->limit(6)
            ->get();

        // Popular topics (from tbl_topic) for Home "Topik Populer" section and search quick tags.
        $popularTopics = Topic::query()
            ->whereNotNull('topic_name')
            ->where('topic_name', '<>', '')
            ->orderBy('topic_name', 'asc')
            ->limit(12)
            ->get();

        $categories = Category::orderBy('category_name', 'asc')->get();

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

        return view('Pages/home', compact(
            'speakers',
            'events',
            'trendingTopics',
            'popularTopics',
            'categories'
        ));
    }
    /**
     * Show the application About.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function aboutUs()
    {
        $main = AboutMain::getContent();
        $stories = AboutStory::ordered();
        $testimonials = AboutTestimonial::ordered();
        return view('Pages/about', compact('main', 'stories', 'testimonials'));
    }

    /**
     * List published articles (public).
     */
    public function articles()
    {
        $articles = Article::published()->with('author')->latest('published_at')->paginate(9);
        return view('Pages.articles.index', compact('articles'));
    }

    /**
     * Single article by slug (public).
     */
    public function articleShow($slug)
    {
        $article = Article::published()->where('slug', $slug)->with('author')->firstOrFail();
        return view('Pages.articles.show', compact('article'));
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
