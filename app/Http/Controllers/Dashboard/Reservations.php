<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservation;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\User;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Status;
use App\Models\ActivityLog;
use Auth;
use File;
use Validator;

class Reservations extends Controller
{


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
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Event::with('eventCategory', 'status');

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->get('status_id'));
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        if ($request->get('export') === 'csv') {
            return $this->exportReservationsCsv($query->orderBy('created_at', 'desc')->get());
        }

        $perPage = (int) $request->get('per_page', 10);
        $allowed = [10, 25, 50, 100];
        if (!in_array($perPage, $allowed, true)) {
            $perPage = 10;
        }
        $Reservations = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        $Statuses = Status::all();
        return view('Dashboard.Reservations.index', compact('Reservations', 'perPageOptions', 'perPage', 'Statuses'));
    }

    protected function exportReservationsCsv($items)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="reservations-' . date('Y-m-d') . '.csv"',
        ];
        $callback = function () use ($items) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, [__('No.'), __('Event Name'), __('Category'), __('Status'), __('Created')]);
            foreach ($items as $i => $e) {
                fputcsv($out, [
                    $i + 1,
                    $e->event_name ?? '',
                    $e->eventCategory->event_category_name ?? '',
                    $e->status->status_name ?? '',
                    $e->created_at ? $e->created_at->format('Y-m-d H:i') : '',
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.Reservations.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Reservasi dibuat dari front (Event Planner / Pilih Paket). Dashboard hanya list & edit.
        return redirect()->route('Reservations.index')
            ->with('info', __('Create reservation from the website (Event Planner or Package Program).'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {
        //To Get All Speakers
        $Reservation = Event::with('eventCategory')->with('status')->where('slug', '=', $slug)->firstOrFail();
        $eventCategories = EventCategory::all();
        $status = Status::all();
        return view('Dashboard.Reservations.edit',compact('Reservation','eventCategories','status'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $Title_en
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $slug)
    {
        $event = Event::where('slug', '=', $slug)->firstOrFail();
        $request->validate([
            'event_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_category_id' => 'required|exists:tbl_event_category,event_category_id',
            'status_id' => 'required|exists:tbl_status,status_id',
        ]);

        $event->event_name = $request->input('event_name');
        $event->description = $request->input('description');
        $event->event_category_id = $request->input('event_category_id');
        $event->status_id = $request->input('status_id');
        $event->save();

        ActivityLog::log('updated', 'reservation', $event->event_id, $event->event_name);

        return redirect()->route('Reservations.index')
            ->with('success', __('Reservation updated successfully.'));
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Event::findOrFail($id);
        ActivityLog::log('deleted', 'reservation', $item->event_id, $item->event_name);
        $item->delete();
        return back()->with('Delete', 'Reservation deleted successfully');
    }
}
