<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\ViewSpeaker;
use App\Models\ViewEvents;
use App\Models\Category;
use App\Models\Topic;

class Speakers extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index(Request $request) {
		$categories = Category::orderBy('category_name', 'asc')->get();
        $topics = Topic::orderBy('topic_name', 'asc')->get();
		$query = ViewSpeaker::query();
		$eventId = $request->query('update', 0);
		$keyword = session('keyword');

		$perPage = 10;
		$page = $request->input('page', 1);

        // Check for search filters and apply them
        if ($request->has('category') && $request->category && $request->category != 'all') {
			$query = $query->where('category_names', 'like', '%' . $request->category . '%');
        }

        if ($request->has('topic') && $request->topic && $request->topic != 'all') {
			$query = $query->where('topic_names', 'like', '%' . $request->topic . '%');
        }

        if (($request->filled('searchby') && $request->filled('keyword')) || !empty($keyword)) {
			$searchby = $request->searchby;
			$keyword = $keyword ?? $request->keyword;
	
			// Apply search based on 'searchby' value
			switch ($searchby) {
				case 'pembicara':
					$query->where('speaker_name', 'like', '%' . $keyword . '%');
					break;
				case 'agen':
					$query->where('under', 'like', '%' . $keyword . '%')
						  ->where('role_name', 'Agent');
					break;
				case 'company':
					$query->where('under', 'like', '%' . $keyword . '%')
						  ->where('role_name', 'Company');
					break;
				case 'all':
					$query->where(function($query) use ($keyword) {
						$query->where('speaker_name', 'like', '%' . $keyword . '%')
							->orWhere('under', 'like', '%' . $keyword . '%')
							->orWhere('description', 'like', '%' . $keyword . '%');
					});
					break;
				default:
					$query->where(function($query) use ($keyword) {
						$query->where('speaker_name', 'like', '%' . $keyword . '%')
							->orWhere('under', 'like', '%' . $keyword . '%')
							->orWhere('description', 'like', '%' . $keyword . '%');
					});
				break;
			}
		}

		// Get speaker data with pagination
		$speakers = $query->paginate($perPage, ['*'], 'page', $page);

		// Check if the request is AJAX for "Load More" functionality
		if ($request->ajax()) {
			return response()->json([
				'html' => view('Pages.Speakers.speaker-list', compact('speakers', 'categories', 'topics', 'eventId'))->render(), // Send the partial view with more speakers
				'nextPage' => $speakers->currentPage() + 1,
				'lastPage' => $speakers->lastPage(),
			]);
		}

        // Return the view with the filtered speaker results
        return view('Pages.Speakers.index', compact('speakers', 'categories', 'topics', 'eventId'));
	}

	public function getTopicsByCategory($categoryId) {
		// Fetch topics based on the selected category
		$topics = Topic::where('category_id', $categoryId)->get();
		
		return response()->json($topics);
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $slug
	 * @return \Illuminate\Http\Response
	 */
	public function show($slug, Request $request) {
		// This query to get slug Speaker
	    $speaker = ViewSpeaker::where('slug', '=', $slug)->firstOrFail();
        $randomSpeakers = ViewSpeaker::inRandomOrder()->take(4)->get();
		$eventId = $request->query('update');
		$packagePrograms = ViewEvents::select(
								'event_id', 
								'event_name', 
								'description',
								'event_category_name', 
								'summary_type', 
								'summary_days', 
								'summary_schedule', 
								'slug',
								'event_poster',
							)
							->where('speakers', 'LIKE', '%' . $speaker->speaker_name . '%')
                            ->where('is_package_program', true)
							->where('user_reservation_id', null)
							->distinct()
							->get();
		$limitPackage = 3;

	    return view('Pages.Speakers.show', compact('speaker', 'randomSpeakers', 'packagePrograms', 'limitPackage', 'eventId'));
	}

	public function search(Request $request) {
		$keyword = $request->input('keyword');
		session(['keyword' => $keyword]);
		return redirect()->route('speakers');
	}
}
