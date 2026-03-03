<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use Auth;
use Carbon\Carbon;
use App\Models\ViewSpeaker;
use App\Models\ViewEvents;
use App\Models\EventCategory;
use App\Models\Category;
use App\Models\Guest;
use App\Models\Topic;
use App\Models\Event;
use App\Models\Schedule;
use App\Models\ScheduleSpeaker;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class EventPlanner extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index(Request $request) {
		$categories = Category::all();
        $topics = Topic::all();
		$eventCategories = EventCategory::all();
		$query = ViewSpeaker::query();

		$perPage = 10;
		$page = $request->input('page', 1);

		$speakers = $query->paginate($perPage, ['*'], 'page', $page);
        $params = ['speakers', 'categories', 'topics', 'eventCategories'];
		$priceFormula = config('system.status.price_formula');

		if ($request->ajax()) {
			return response()->json([
				'html' => view('Pages.EventPlanner.index', compact($params))->render(),
				'nextPage' => $speakers->currentPage() + 1,
				'lastPage' => $speakers->lastPage(),
			]);
		}

        return view('Pages.EventPlanner.index', compact($params));
	}

	public function validateData(Request $request) {
		$data = json_decode($request->input('event'), true);
	
		$validator = Event::validateEventData($data);
		if ($validator->fails()) {
			$firstErrorMessage = $validator->errors()->first();
			return response()->json(['success' => false, 'message' => $firstErrorMessage], 422);
		}
		
		return response()->json(['success' => true, 'message' => 'Validasi sukses']);
	}

	public function store(Request $request) {
		DB::beginTransaction();
		$data = json_decode($request->input('event'), true);
	
		if(!auth()->check()) {
			// Validate guest input form if reservation comes from guest
			$validator = Guest::validateGuestData($data);
		} else {
			// Validate event form if reservation comes from user
			$validator = Event::validateEventData($data);
		}
 
		if ($validator->fails()) {
			$firstErrorMessage = $validator->errors()->first();
			return response()->json(['success' => false, 'message' => $firstErrorMessage], 422);
		}
	
		try {
			if(!auth()->check()) {
				$guestData = $data['guest_data'];
				Guest::create([
					'guest_id' => $guestData['guest_id'],
					'guest_name' => $guestData['guest_name'],
					'email' => $guestData['email'],
					'phone_number' => $guestData['phone_number']
				]);
				$guestData['id'] = $guestData['guest_id'];
				$guestData['name'] = $guestData['guest_name'];
			} else {
				$guestData = [
					'id' => auth()->user()->user_id,
					'name' => auth()->user()->fullname,
					'email' => auth()->user()->email,
					'phone_number' => auth()->user()->phone_number
				];
			}

			$fileName = null;
			if ($request->hasFile('event_poster')) {
				$fileName = Str::random(10) . '_poster.' . $request->file('event_poster')->extension();
                $request->file('event_poster')->move(public_path('assets/images/event-poster'), $fileName);
			}
			
			$event = Event::create([
				'event_name' => $data['event_name'],
				'event_category_id' => $data['event_category_id'],
				'description' => $data['description'] ?? null,
				'event_poster' => $fileName,
				'status_id' => config('system.status.requested'),
				'is_package_program' => isset($data['is_package_program']) && $data['is_package_program'] ? 1 : 0,
				'price' => 0,
				'user_reservation_id' => auth()->check() ? auth()->user()->user_id : $data['user_reservation_id']
			]);
	
			$totalPrice = 0;
			foreach ($data['schedules'] as $scheduleData) {
				$schedule = Schedule::create([
					'session_name' => $scheduleData['session_name'],
					'is_offline' => $scheduleData['is_offline'],
					'address' => $scheduleData['address'] ?? null,
					'date' => Carbon::createFromFormat('d-m-Y', $scheduleData['date'])->format('Y-m-d'),
					'time_start' => $scheduleData['time_start'],
					'time_end' => $scheduleData['time_end'],
					'topic_id' => $scheduleData['topic_id'],
					'event_id' => $event->event_id,
				]);
	
				foreach ($scheduleData['speakers'] as $speakerData) {
					ScheduleSpeaker::create([
						'schedule_id' => $schedule->schedule_id,
						'speaker_id' => $speakerData['speaker_id'],
						'priority' => $speakerData['priority'],
						'price' => $speakerData['price'] ?? 0
					]);

					if ($speakerData['priority'] == 1) {
						$totalPrice += $speakerData['price'] ?? 0;
					}
				}
			}

			$event->update(['price' => $totalPrice]);
			
			Mail::send('emails.reservation', ['user' => $guestData, 'reservation' => $data, 'isUpdate' => false], function ($message) use ($guestData, $data) {
				$message->to($guestData['email']);
				$message->subject('Reservasi Anda akan kami tinjau');
			});	
			
			Mail::send('emails.admin-reservation', ['user' => $guestData, 'reservation' => $data, 'isUpdate' => false], function ($message) use ($guestData, $data) {
				$message->to('halo@lifeguru.id');
				$message->subject('Terdapat reservasi baru');
			});	
	
			DB::commit();
	
			return response()->json(['success' => true, 'message' => 'Rancangan acara berhasil disimpan!']);
		} catch (\Exception $e) {
			DB::rollBack();
			Log::error('Error saving event data: ' . $e->getMessage());
			return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
		}
	}

	public function saveUpdate(Request $request) {
		DB::beginTransaction();
		$data = json_decode($request->input('event'), true);
	
		if (empty($data['event_poster']) || !$request->hasFile('event_poster')) {
			unset($data['event_poster']);
		}
	
		// Validate event form if reservation comes from user
		$validator = Event::validateEventData($data);
	
		if ($validator->fails()) {
			$firstErrorMessage = $validator->errors()->first();
			return response()->json(['success' => false, 'message' => $firstErrorMessage], 422);
		}
	
		try {
			$fileName = null;
			if ($request->hasFile('event_poster')) {
				$fileName = Str::random(10) . '_poster.' . $request->file('event_poster')->extension();
				$request->file('event_poster')->move(public_path('assets/images/event-poster'), $fileName);
			}
	
			$event = null;
			if (isset($data['event_id'])) {
				// Update existing event
				$event = Event::findOrFail($data['event_id']);
				$event->update([
					'event_name' => $data['event_name'],
					'event_category_id' => $data['event_category_id'],
					'description' => $data['description'] ?? null,
					'event_poster' => $fileName ?? $event->event_poster,
					'price' => $data['price'] ?? 0,
				]);
	
				// Hapus schedule yang tidak ada di data baru
				$existingScheduleIds = Schedule::where('event_id', $data['event_id'])->pluck('schedule_id')->toArray();
				$newScheduleIds = array_column($data['schedules'], 'schedule_id');
				$schedulesToDelete = array_diff($existingScheduleIds, $newScheduleIds);
				Schedule::whereIn('schedule_id', $schedulesToDelete)->delete();
	
				// Hapus speaker yang tidak ada di setiap schedule
				foreach ($data['schedules'] as $scheduleData) {
					if (isset($scheduleData['schedule_id'])) {
						$existingSpeakerPriorities = ScheduleSpeaker::where('schedule_id', $scheduleData['schedule_id'])
							->pluck('priority')
							->toArray();
						$newSpeakerPriorities = array_column($scheduleData['speakers'], 'priority');
						$speakersToDelete = array_diff($existingSpeakerPriorities, $newSpeakerPriorities);
						ScheduleSpeaker::where('schedule_id', $scheduleData['schedule_id'])
							->whereIn('priority', $speakersToDelete)
							->delete();
					}
				}
			}
	
			$totalPrice = 0;

			// Tambahkan atau perbarui schedule dan speaker
			foreach ($data['schedules'] as $scheduleData) {
				$schedule = isset($scheduleData['schedule_id']) 
							? Schedule::find($scheduleData['schedule_id']) 
							: new Schedule();
	
				$schedule->fill([
					'event_id' => $data['event_id'],
					'session_name' => $scheduleData['session_name'],
					'is_offline' => $scheduleData['is_offline'],
					'address' => $scheduleData['is_offline'] == 1 ? $scheduleData['address'] : null,
					'date' => Carbon::createFromFormat('d-m-Y', $scheduleData['date'])->format('Y-m-d'),
					'time_start' => $scheduleData['time_start'],
					'time_end' => $scheduleData['time_end'],
					'topic_id' => $scheduleData['topic_id'],
				])->save();
	
				foreach ($scheduleData['speakers'] as $speakerData) {
					$scheduleSpeaker = ScheduleSpeaker::where('schedule_id', $schedule->schedule_id)
						->where('priority', $speakerData['priority'])
						->first() ?? new ScheduleSpeaker();
	
					$scheduleSpeaker->fill([
						'schedule_id' => $schedule->schedule_id,
						'speaker_id' => $speakerData['speaker_id'],
						'priority' => $speakerData['priority'],
						'price' => $speakerData['price'] ?? 0,
					])->save();

					if ($speakerData['priority'] == 1) {
						$totalPrice += $speakerData['price'] ?? 0;
					}
				}
			}

			$event->update(['price' => $totalPrice]);
	
			DB::commit();
			return response()->json([
				'success' => true,
				'message' => 'Rancangan acara berhasil diperbarui!',
				'backUrl' => route('user.update-reservation', ['eventId' => Crypt::encrypt($data['event_id'])])
			]);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['success' => false, 'file' => $e->getFile(), 'line' => $e->getLine(), 'message' => $e->getMessage()], 500);
		}
	}	

	// For preview only
	public function templateEmail() {
		$user = [
			'guest_id' => 'guest_id',
			'guest_name' => 'guest_name',
			'email' => 'email',
			'phone_number' => 'phone_number'
		];

		$reservation = [
			'event_name' => 'event_name',
			'event_category_id' => 'event_category_id',
			'event_category_name' => 'event_category_name',
			'description' => 'description',
			'status_id' => config('system.status.requested'),
			'is_package_program' => false,
			'price' => 0,
			'user_reservation_id' => 'user_reservation_id',
			'schedules' => [
				[
					'session_name' => 'session_name',
					'is_offline' => true,
					'address' => 'address',
					'date' => '2024-11-02',
					'time_start' => '09:00',
					'time_end' => '11:00',
					'topic_id' => 'topic_id',
					'topic_name' => 'topic_name',
					'speakers' => [
						[
							'session' => 0,
							'speaker_id' => 1,
							'name' => 'John Doe',
							'company' => 'John Doe',
							'expertise' => 'AI Expert, Digital Marketing, Leadership in Startups',
							'price' => 950000,
							'priority' => 1
						], 
						[
							'session' => 0,
							'speaker_id' => 2,
							'name' => 'Bob Brown',
							'company' => 'Innova Corp',
							'expertise' => 'E-Commerce Strategist',
							'price' => 950000,
							'priority' => 2
						]
					]
				],
				[
					'session_name' => 'session_name',
					'is_offline' => true,
					'address' => 'address',
					'date' => '2024-11-02',
					'time_start' => '12:00',
					'time_end' => '14:00',
					'topic_id' => 'topic_id',
					'topic_name' => 'topic_name',
					'speakers' => [
						[
							'session' => 0,
							'speaker_id' => 2,
							'name' => 'Bob Brown',
							'company' => 'Innova Corp',
							'expertise' => 'E-Commerce Strategist',
							'price' => 950000,
							'priority' => 1
						],
						[
							'session' => 0,
							'speaker_id' => 1,
							'name' => 'John Doe',
							'company' => 'John Doe',
							'expertise' => 'AI Expert, Digital Marketing, Leadership in Startups',
							'price' => 950000,
							'priority' => 2
						]
					]
				]
			]
		];

        $params = ['user', 'reservation'];

        return view('emails.reservation', compact($params));
	}
}
