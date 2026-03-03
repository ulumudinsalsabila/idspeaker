<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

use App\Models\ViewEvents;
use App\Models\ViewSpeaker;
use App\Models\ViewSpeakerSchedule;
use App\Models\EventCategory;
use App\Models\Category;
use App\Models\Event;
use App\Models\Topic;

class PackageProgram extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index(Request $request) {
		$categories = Category::orderBy('category_name', 'asc')->get();
        $topics = Topic::orderBy('topic_name', 'asc')->get();
		$eventCategories = EventCategory::orderBy('event_category_name', 'asc')->get();
		$keyword = session('package_name');
		$speakerSession = session('package_speaker');

		$query = ViewEvents::query();

		$perPage = 10;
		$page = $request->input('page', 1);
		$counter = $request->get('counter', 0);

        if ($request->has('topic_category') && $request->topic_category && $request->topic_category != 'all') {
			$query = $query->where('topic_category_name', 'like', '%' . $request->topic_category . '%');
        }

        if ($request->has('topic') && $request->topic && $request->topic != 'all') {
			$query = $query->where('topic_name', 'like', '%' . $request->topic . '%');
        }

        if ($request->has('tipe_event') && $request->tipe_event && $request->tipe_event != 'all') {
			$query = $query->where('summary_type', 'like', '%' . $request->tipe_event . '%');
        }

        if ($request->has('event_category') && $request->event_category && $request->event_category != 'all') {
			$query = $query->where('event_category_name', 'like', '%' . $request->event_category . '%');
        }

		if ($request->has('minPrice') && $request->has('maxPrice')) {
			$minPrice = $this->sanitizePrice($request->minPrice);
			$maxPrice = $this->sanitizePrice($request->maxPrice);

			$query->whereBetween('price', [(float)$minPrice, (float)$maxPrice]);
		}

		if (($request->filled('searchby') && $request->filled('keyword')) || !empty($keyword)) {
			$searchby = $speakerSession ? 'pembicara' : $request->searchby;
			$keyword = $keyword ?? $request->keyword;

			switch ($searchby) {
				case 'event':
					$query->where('event_name', 'like', '%' . $keyword . '%');
					break;
				case 'pembicara':
					$query->where('speakers', 'like', '%' . $keyword . '%');
					break;
				case 'agen':
					$query->where('organizer', 'like', '%' . $keyword . '%')
						  ->where('role_name', 'Agent');
					break;
				case 'company':
					$query->where('organizer', 'like', '%' . $keyword . '%')
						  ->where('role_name', 'Company');
					break;
				case 'all':
					$query->where(function($query) use ($keyword) {
						$query->where('speakers', 'like', '%' . $keyword . '%')
							->orWhere('organizer', 'like', '%' . $keyword . '%')
							->orWhere('event_name', 'like', '%' . $keyword . '%')
							->orWhere('session_name', 'like', '%' . $keyword . '%')
							->orWhere('description', 'like', '%' . $keyword . '%');
					});
					break;
				default:
					$query->where(function($query) use ($keyword) {
						$query->where('speakers', 'like', '%' . $keyword . '%')
							->orWhere('organizer', 'like', '%' . $keyword . '%')
							->orWhere('event_name', 'like', '%' . $keyword . '%')
							->orWhere('session_name', 'like', '%' . $keyword . '%')
							->orWhere('description', 'like', '%' . $keyword . '%');
					});
					break;
			}
		}

		$query = $query->where([
			['user_reservation_id', null],
			['is_package_program', true]
		]);
		
		$eventsRaw = $query->get();

		$events = [];
		foreach ($eventsRaw as $event) {
			if (!isset($events[$event->event_id])) {
				$events[$event->event_id] = [
					'event_id' => $event->event_id,
					'event_name' => $event->event_name,
					'event_category_id' => $event->event_category_id,
					'event_category_name' => $event->event_category_name,
					'topic_category_id' => $event->topic_category_id,
					'topic_category_name' => $event->topic_category_name,
					'topic_id' => $event->topic_id,
					'topic_name' => $event->topic_name,
					'description' => $event->description,
					'organizer' => $event->organizer,
					'status_id' => $event->status_id,
					'payment_id' => $event->payment_id,
					'is_package_program' => $event->is_package_program,
					'price' => $event->price,
					'user_reservation_id' => $event->user_reservation_id,
					'slug' => $event->slug,
					'summary_schedule' => $event->summary_schedule,
					'summary_days' => $event->summary_days,
					'summary_type' => $event->summary_type,
					'event_poster' => $event->event_poster,
					'schedules' => []
				];
			}

			$speakersArray = explode(',', $event->speakers);
			$mainSpeakers = $otherSpeakers = [];

			foreach ($speakersArray as $index => $speaker) {
				if ($index === 0) {
					$mainSpeakers[] = trim($speaker);
				} else {
					$otherSpeakers[] = trim($speaker);
				}
			}

			$events[$event->event_id]['schedules'][] = [
				'schedule_id' => $event->schedule_id,
				'session_name' => $event->session_name,
				'main_speaker' => implode(', ', $mainSpeakers), 
				'other_speakers' => implode(', ', $otherSpeakers), 
				'organizer' => $event->organizer, 
				'is_offline' => $event->is_offline,
				'address' => $event->address,
				'session_date' => $event->session_date,
				'time_start' => $event->time_start,
				'time_end' => $event->time_end,
			];
		}

		$eventsCollection = collect($events);
		$programPackages = new LengthAwarePaginator(
			$eventsCollection->forPage($page, $perPage), // Items for current page
			$eventsCollection->count(), // Total items
			$perPage, // Items per page
			$page, // Current page
			['path' => $request->url(), 'query' => $request->query()] // Path and query parameters for pagination links
		);
		$minPrice = $eventsCollection->min('price');
		$maxPrice = $eventsCollection->max('price');

		$params = ['programPackages', 'categories', 'topics', 'eventCategories', 'counter', 'minPrice', 'maxPrice'];

		if ($request->ajax()) {
			return response()->json([
				'html' => view('Pages.PackageProgram.paket-list', compact($params))->render(),
				'nextPage' => $programPackages->currentPage() + 1,
				'lastPage' => $programPackages->lastPage(),
			]);
		}
        
        return view('Pages.PackageProgram.index', compact($params));
	}
	
	private function sanitizePrice($price){
		$sanitizedPrice = str_replace(['Rp', '.', ','], '', $price);
		return (float)trim($sanitizedPrice);
	}

	public function getTopicsByCategory($categoryId) {
		// Fetch topics based on the selected category
		$topics = Topic::where('category_id', $categoryId)->get();
		return response()->json($topics);
	}

	public function getPackage($eventId) {
		$event = ViewEvents::where('event_id', $eventId)->get();
		$speakers = ViewSpeakerSchedule::where('event_id', $eventId)->get();
		$speakerIds = $speakers->pluck('speaker_id')->toArray();
		$detailSpeakers = ViewSpeaker::whereIn('speaker_id', $speakerIds)->get()->keyBy('speaker_id');
		$speakerEvent = [];
		foreach($event as $index => $schedule) {
			foreach($speakers as $speaker) {
				if($schedule['schedule_id'] == $speaker['schedule_id']) {
					$speakerEvent[] = [
						'speaker_id' => $speaker['speaker_id'],
						'speaker_name' => $speaker['speaker_name'],
						'priority' => $speaker['priority'],
						'price' => $speaker['price'],
						'base_price' => $speaker['base_price'],
						'company' => $detailSpeakers[$speaker['speaker_id']]['under'],
						'expertise' => $detailSpeakers[$speaker['speaker_id']]['topic_names'],
					];
				}
			}

			$event[$index]['speakers'] = $speakerEvent;
		}
		return response()->json($event);
	}

	public function detail($packageName) {
		session(['package_name' => $packageName]);
		return redirect()->route('package-programs');
	}

	public function listBySpeaker($speakerName) {
		session(['search_type' => 'pembicara']);
		session(['package_name' => $speakerName]);
		return redirect()->route('package-programs');
	}
}
