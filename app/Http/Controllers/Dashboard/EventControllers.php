<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEvent;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\ImageUpload;
use App\User;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventDetailItem;
use Auth;
use File;
use Validator;
use App\Instagram;
use Illuminate\Support\Facades\Storage;

class EventControllers extends Controller
{
    /** Apakah user saat ini admin (bisa lihat semua package/event) — logic sama dengan SpeakerControllers */
    private function isAdmin()
    {
        $role = Auth::user()->role ?? null;
        if (!$role) {
            return false;
        }
        return $role->group_role === 'superadmin' || $role->role_name === 'Admin';
    }

    /**
     * Show the middleware dashboard Super-Admin.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function __construct()
    {
        // $this->middleware(['auth','role_or_permission:Super-Admin|edit articles']);
    }

    /**
     * Display a listing of the resource.
     * Admin (group_role superadmin) lihat semua; non-admin hanya event yang di-reserve sendiri (user_reservation_id).
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $allowed = [10, 25, 50, 100];
        if (!in_array($perPage, $allowed, true)) {
            $perPage = 10;
        }
        $query = Event::with('eventCategory')->orderByDesc('event_id');
        if (!$this->isAdmin()) {
            $query->where('user_reservation_id', Auth::user()->user_id);
        }
        $EventControllers = $query->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.EventControllers.index', compact('EventControllers', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    /**
     * Normalize price to integer (rupiah) for storage.
     * Handles: "5.000.000", "5000000", "5000000.00" (trailing .00 must not become extra digits).
     */
    private function normalizePrice($value)
    {
        if ($value === null || $value === '') {
            return '0';
        }
        $value = trim((string) $value);
        // If value ends with .XX or ,XX (exactly 2 digits = decimal/cents), use only integer part to avoid "5000000.00" -> 500000000
        if (preg_match('/^(.+)[.,](\d{2})$/', $value, $m)) {
            $value = $m[1];
        }
        $digits = preg_replace('/\D/', '', $value);
        return $digits !== '' ? $digits : '0';
    }

    public function create()
    {
        $categories = EventCategory::orderBy('event_category_name')->get();
        return view('Dashboard.EventControllers.form', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge(['price' => $this->normalizePrice($request->input('price'))]);
        $request->validate([
            'event_name' => 'required|string|max:255',
            'event_category_id' => 'required|exists:tbl_event_category,event_category_id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'short_description' => 'nullable|string|max:500',
            'location_type' => 'nullable|in:online,offline,hybrid',
            'duration_days' => 'nullable|integer|min:0|max:365',
            'duration_sessions' => 'nullable|integer|min:0|max:99',
            'event_poster' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $posterPath = $this->storeEventPoster($request->file('event_poster'));

        $nextEventId = (int) Event::max('event_id') + 1;
        $event = Event::create([
            'event_id' => $nextEventId,
            'event_name' => $request->event_name,
            'event_category_id' => $request->event_category_id,
            'description' => $request->description,
            'short_description' => $request->short_description,
            'location_type' => $request->location_type,
            'duration_days' => $request->duration_days ?: null,
            'duration_sessions' => $request->duration_sessions ?: null,
            'is_package_program' => true,
            'price' => $this->normalizePrice($request->price),
            'user_reservation_id' => Auth::user()->user_id,
            'event_poster' => $posterPath ?? '',
        ]);

        $this->syncDetailItems($event, $request->input('detail_items', []));

        return redirect()->route('EventControllers.index')
            ->with('success', __('Package program created successfully.'));
    }

    public function edit($slug)
    {
        $Event = Event::with('detailItems')->where('slug', '=', $slug)->firstOrFail();
        $categories = EventCategory::orderBy('event_category_name')->get();
        return view('Dashboard.EventControllers.form', compact('Event', 'categories'));
    }

    public function update(Request $request, $slug)
    {
        $Event = Event::where('slug', '=', $slug)->firstOrFail();
        $request->merge(['price' => $this->normalizePrice($request->input('price'))]);
        $request->validate([
            'event_name' => 'required|string|max:255',
            'event_category_id' => 'required|exists:tbl_event_category,event_category_id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'short_description' => 'nullable|string|max:500',
            'location_type' => 'nullable|in:online,offline,hybrid',
            'duration_days' => 'nullable|integer|min:0|max:365',
            'duration_sessions' => 'nullable|integer|min:0|max:99',
            'event_poster' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $Event->event_name = $request->event_name;
        $Event->event_category_id = $request->event_category_id;
        $Event->description = $request->description;
        $Event->short_description = $request->short_description;
        $Event->location_type = $request->location_type;
        $Event->duration_days = $request->duration_days ?: null;
        $Event->duration_sessions = $request->duration_sessions ?: null;
        $Event->price = $this->normalizePrice($request->price);

        $newPosterPath = $this->storeEventPoster($request->file('event_poster'));
        if ($newPosterPath !== null) {
            $Event->event_poster = $newPosterPath;
        }

        $Event->save();

        $this->syncDetailItems($Event, $request->input('detail_items', []));

        return redirect()->route('EventControllers.index')
            ->with('success', __('Package program updated successfully.'));
    }

    /**
     * Simpan file poster event; return path untuk disimpan di DB atau null jika tidak ada file.
     */
    private function storeEventPoster($file): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }
        $path = $file->store('event-posters', 'public');
        return $path ? 'storage/' . $path : null;
    }

    /**
     * Sync detail items for an event (create/update/delete).
     */
    private function syncDetailItems(Event $event, array $items): void
    {
        $event->detailItems()->delete();

        $valid = array_filter($items, function ($row) {
            return !empty(trim($row['item_name'] ?? ''));
        });

        foreach (array_values($valid) as $index => $row) {
            EventDetailItem::create([
                'event_id' => $event->event_id,
                'item_name' => trim($row['item_name'] ?? ''),
                'description' => trim($row['description'] ?? ''),
                'sort_order' => $index,
            ]);
        }
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $event_id
     * @return \Illuminate\Http\Response
     */
    public function destroy($event_id)
    {
        $Event = Event::findOrFail($event_id);
        $Event->detailItems()->delete();
        $Event->delete();
        return back()->with('Delete', 'Events deleted successfully');
    }
}
