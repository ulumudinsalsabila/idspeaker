<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Pagination\LengthAwarePaginator;

use App\Models\EventCategory;
use App\Models\Category;
use App\Models\Event;
use App\Models\Payment;
use App\Models\PaymentReceipt;
use App\Models\Topic;
use App\Models\ViewEvents;
use App\Models\ViewSpeakerSchedule;

use App\Services\StatusService;

class UserProfile extends Controller {
    public function profile() {
        $user = User::where('user_id', auth()->user()->user_id)->first();
        return view('Pages/UserProfile/profile', compact('user'));
    }

    public function myReservation(Request $request) {
        $user = User::where('user_id', auth()->user()->user_id)->first();
		$eventCategories = EventCategory::all();

		$query = ViewEvents::query();
        $query->orderBy('reservation_date', 'desc');

        // Get status from tbl_status
        $status = [
            'requested' => config('system.status.requested'),
            'on_process' => config('system.status.on_process'),
            'waiting_for_payment' => config('system.status.waiting_for_payment'),
            'transfered' => config('system.status.transfered'),
            'paid' => config('system.status.paid'),
            'completed' => config('system.status.completed'),
            'cancelled' => config('system.status.cancelled'),
        ];

		$perPage = 10;
		$page = $request->input('page', 1);
        
        if ($request->filled('keywords')) {
            $keyword = $request->keywords;
            $query->where(function ($query) use ($keyword) {
                $query->where('speakers', 'like', '%' . $keyword . '%')
                    ->orWhere('organizer', 'like', '%' . $keyword . '%')
                    ->orWhere('event_name', 'like', '%' . $keyword . '%')
                    ->orWhere('session_name', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }
        
        if ($request->has('event_category') && $request->event_category && $request->event_category != 'all') {
			$query = $query->where('event_category_name', 'like', '%' . $request->event_category . '%');
        }
        
        if ($request->filled('daterange')) {
            [$startDate, $endDate] = explode(' - ', $request->daterange);
            $startDate = Carbon::parse($startDate)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::parse($endDate)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween('reservation_date', [$startDate, $endDate]);
        }
        
        if ($request->filled('status') && $request->status !== 'all') {
            $statusMapping = [
                'ongoing' => [
                    $status['requested'],
                    $status['on_process'],
                    $status['waiting_for_payment'],
                    $status['transfered'],
                    $status['paid']
                ],
                'successful' => [$status['completed']],
                'unsuccessful' => [$status['cancelled']]
            ];
            $query->whereIn('status_id', $statusMapping[$request->status]);
        }

		$query = $query->where([
                    ['user_reservation_id', '=', auth()->user()->user_id]
                ]);
        
        $eventsRaw = $query->get();

        $groupedEvents = $eventsRaw->groupBy('event_id');
        $ongoingCount = $groupedEvents->filter(function ($events) use($status) {
            return $events->first()->status_id < $status['completed'];
        })->count();

        $completedCount = $groupedEvents->filter(function ($events) use($status) {
            return $events->first()->status_id == $status['completed'];
        })->count();

        $cancelledCount = $groupedEvents->filter(function ($events) use($status) {
            return $events->first()->status_id == $status['cancelled'];
        })->count();

        // Calculate total investment for completed reservations
        $totalInvestment = $groupedEvents->filter(function ($events) use($status) {
            return $events->first()->status_id == $status['completed'];
        })->sum(function ($events) {
            return $events->first()->price;
        });

		$events = [];
		foreach ($eventsRaw as $event) {
			if (!isset($events[$event->event_id])) {
                if($event->status_id < $status['completed']) {
                    $statusColor = 'orange';
                } else if($event->status_id == $status['completed']) {
                    $statusColor = 'green';
                } else if($event->status_id == $status['cancelled']) {
                    $statusColor = 'red';
                }

				$events[$event->event_id] = [
                    'encrypted_event_id' => Crypt::encrypt($event->event_id),
					'event_id' => $event->event_id,
					'event_name' => $event->event_name,
					'reservation_date' => $event->reservation_date,
					'event_category_id' => $event->event_category_id,
					'event_category_name' => $event->event_category_name,
					'topic_category_id' => $event->topic_category_id,
					'topic_category_name' => $event->topic_category_name,
					'topic_id' => $event->topic_id,
					'topic_name' => $event->topic_name,
					'description' => $event->description,
					'organizer' => $event->organizer,
					'status_id' => $event->status_id,
					'status_name' => $event->status_name,
                    'status_color' => $statusColor,
					'payment_id' => $event->payment_id,
					'is_package_program' => $event->is_package_program,
					'price' => $event->price,
					'user_reservation_id' => $event->user_reservation_id,
					'slug' => $event->slug,
					'summary_schedule' => $event->summary_schedule,
					'summary_days' => $event->summary_days,
					'summary_type' => $event->summary_type,
                    'start_session_date' => $event->session_date,
                    'end_session_date' => $event->session_date,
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

            $events[$event->event_id]['start_session_date'] = min($events[$event->event_id]['start_session_date'], $event->session_date);
            $events[$event->event_id]['end_session_date'] = max($events[$event->event_id]['end_session_date'], $event->session_date);
		}

		$eventsCollection = collect($events);
		$myReservations = new LengthAwarePaginator(
			$eventsCollection->forPage($page, $perPage), // Items for current page
			$eventsCollection->count(), // Total items
			$perPage, // Items per page
			$page, // Current page
			['path' => $request->url(), 'query' => $request->query()] // Path and query parameters for pagination links
		);

		$params = [
            'user', 'myReservations', 'eventCategories',
            'ongoingCount', 'completedCount', 'cancelledCount', 'totalInvestment'
        ];

		if ($request->ajax()) {
			return response()->json([
				'html' => view('Pages.UserProfile.reservation-item', compact($params))->render(),
				'nextPage' => $myReservations->currentPage() + 1,
				'lastPage' => $myReservations->lastPage(),
			]);
		}
        
        return view('Pages.UserProfile.my-reservation', compact($params));
    }

    public function reservationDetail($eventId) {
        $encryptedEventId = $eventId;
        $eventId = Crypt::decrypt($eventId);
        $eventDetail = ViewEvents::where('event_id', $eventId)->get();
        $event = $eventDetail[0];

        foreach($eventDetail as $index => $event) {
            if($event->status_id < config('system.status.completed')) {
                $statusColor = 'orange';
            } else if($event->status_id == config('system.status.completed')) {
                $statusColor = 'green';
            } else if($event->status_id == config('system.status.cancelled')) {
                $statusColor = 'red';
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
            
            $event->encrypted_event_id = $encryptedEventId;
            $event->status_color = $statusColor;
            $event->main_speaker = implode(', ', $mainSpeakers);
            $event->other_speakers = implode(', ', $otherSpeakers);
        }

        $uploadedFileUrl = null;
        $paymentMethod = null;
        if ($event->payment_id) {
            $receipt = PaymentReceipt::where('payment_id', $event->payment_id)->first();
            $uploadedFileUrl = $receipt ? $receipt->img_path : null;
            $payment = Payment::find($event->payment_id);
            $paymentMethod = $payment ? $payment->payment_method : null;
        }
        $event->payment_method = $paymentMethod;

        $params = ['event', 'eventDetail', 'uploadedFileUrl'];

        return view('Pages.UserProfile.reservation-detail', compact($params));
    }

    public function updateReservation($eventId) {
        $encryptedEventId = $eventId;
        $eventId = Crypt::decrypt($eventId);

        $categories = Category::all();
        $topics = Topic::all();
		$eventCategories = EventCategory::all();
        $eventDetail = ViewEvents::where('event_id', $eventId)->get();
        $speakersEvent = ViewSpeakerSchedule::where('event_id', $eventId)
            ->get()
            ->map(function ($item) {
                $item->name = $item->speaker_name; 
                unset($item->speaker_name); 
                return $item;
            })
            ->groupBy('event_id')
            ->toArray();

        $events = [];
        $session_index = 0;
        foreach($eventDetail as $event) {
            if (!isset($events[$event->event_id])) {
                if($event->status_id < config('system.status.completed')) {
                    $statusColor = 'orange';
                } else if($event->status_id == config('system.status.completed')) {
                    $statusColor = 'green';
                } else if($event->status_id == config('system.status.cancelled')) {
                    $statusColor = 'red';
                }

				$events[$event->event_id] = [
                    'encrypted_event_id' => Crypt::encrypt($event->event_id),
					'event_id' => $event->event_id,
					'event_name' => $event->event_name,
					'reservation_date' => $event->reservation_date,
					'event_category_id' => $event->event_category_id,
					'event_category_name' => $event->event_category_name,
					'topic_category_id' => $event->topic_category_id,
					'topic_category_name' => $event->topic_category_name,
					'topic_id' => $event->topic_id,
					'topic_name' => $event->topic_name,
					'description' => $event->description,
					'organizer' => $event->organizer,
					'status_id' => $event->status_id,
					'status_name' => $event->status_name,
                    'status_color' => $statusColor,
					'payment_id' => $event->payment_id,
					'is_package_program' => $event->is_package_program,
					'price' => $event->price,
					'user_reservation_id' => $event->user_reservation_id,
					'slug' => $event->slug,
					'summary_schedule' => $event->summary_schedule,
					'summary_days' => $event->summary_days,
					'summary_type' => $event->summary_type,
                    'start_session_date' => $event->session_date,
                    'end_session_date' => $event->session_date,
                    'event_poster' => $event->event_poster,
					'schedules' => []
				];
			}

			$events[$event->event_id]['schedules'][] = [
				'session_id' => $session_index,
				'schedule_id' => $event->schedule_id,
				'session_name' => $event->session_name,
				'organizer' => $event->organizer, 
				'is_offline' => $event->is_offline,
				'address' => $event->address,
				'date' => Carbon::createFromFormat('Y-m-d', $event->session_date)->format('d-m-Y'),
				'time_start' => Carbon::createFromFormat('H:i:s', $event->time_start)->format('H:i'),
				'time_end' => Carbon::createFromFormat('H:i:s', $event->time_end)->format('H:i'),
                'topic_id' => $event->topic_id,
                'topic_name' => $event->topic_name,
			];

            foreach ($speakersEvent[$event->event_id] as $key => $speaker) {
                if($speaker['schedule_id'] == $event->schedule_id) {
                    $speakersEvent[$event->event_id][$key]['session'] = $session_index;
                }
            }

            $session_index++;
        }

        $events = $events[$eventId];
        $speakersEvent = $speakersEvent[$eventId];
        
        $params = [
            'categories', 'topics', 'eventCategories', 
            'events', 'speakersEvent'
        ];

        return view('Pages.UserProfile.update-reservation', compact($params));
    }

    public function updateProfile(Request $request) {
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'phone_number' => 'required|string|max:15',
            'current_password' => 'required_with:new_password',
            'new_password' => 'nullable|string|min:8|confirmed'
        ]);

        $validator->setAttributeNames([
            'fullname' => 'Nama Lengkap',
            'email' => 'Email',
            'phone_number' => 'No Handphone',
            'current_password' => 'Password Saat Ini',
            'new_password' => 'Password Baru'
        ]);

        $user = User::find(auth()->id());
        if ($request->new_password) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'errors' => ['current_password' => ['Password saat ini salah.']],
                ], 422);
            }
        }
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
    
        $user->fullname = $request->fullname;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;
        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }
    
        $user->save();
        auth()->setUser($user); // For not automatically logout after changing password
    
        return response()->json(['success' => true, 'fullname' => $user->fullname, 'email' => $user->email, 'phone_number' => $user->phone_number]);
    }

    public function updatePhoto(Request $request){
        $request->validate([
            'user_img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::find(auth()->id());
        
        if ($request->hasFile('user_img')) {
            $imageName = Str::random(5) . '_profile.' . $request->user_img->extension();
            $request->user_img->move(public_path('assets/images/'.$user->user_id.'/photos'), $imageName);
            $user->user_img = $imageName;
            $user->save();

            return response()->json(['success' => true, 'user_img_url' => asset('assets/images/' . $user->user_id . '/photos/' . $imageName)]);
        }

        return response()->json(['success' => false]);
    }
}
