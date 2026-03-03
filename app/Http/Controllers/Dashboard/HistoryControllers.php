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
use Auth;
use File;
use Validator;
use App\Instagram;

class HistoryControllers extends Controller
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
        $perPage = (int) $request->get('per_page', 10);
        $allowed = [10, 25, 50, 100];
        if (!in_array($perPage, $allowed, true)) {
            $perPage = 10;
        }
        $HistoryControllers = Event::where('user_reservation_id', Auth::user()->user_id)
            ->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.HistoryControllers.index', compact('HistoryControllers', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.HistoryControllers.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // GET validate
        $request->validate([
        'event_name' => 'required',
        'price' => 'required|numeric|min:0',
        ]);

        Event::create([
            'event_name' => $request->event_name,
            'event_category_id' => $request->event_category_id,
            'description' => $request->description,
            'status_id' => $request->status_id,
            'payment_id' => $request->payment_id,
            'is_package_program' => $request->is_package_program,
            'price' => $request->price,
            'user_reservation_id' => $request->user_reservation_id,
            'event_poster' => $request->event_poster,
        ]);
            return redirect()->route('HistoryControllers.index')
                        ->with('success','Events Store successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {
        //To Get All Events
        $Event = Event::where('slug', '=', $slug)->firstOrFail();
        //To Get All ImageUpload
        $ImageUpload = ImageUpload::max('id') + 1;
        // GET Cities
        $Cities = Instagram::all();
        return view('Dashboard.HistoryControllers.edit',compact('Event','ImageUpload','Cities'));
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
        // GET Event
        $Event = Event::where('slug', '=', $slug)->firstOrFail();
        // GET request
        $request->validate([
        'event_name' => 'required',
        'price' => 'required|numeric|min:0',
        ]);

        $Event->event_name = $request->input('event_name');
        $Event->event_category_id = $request->input('event_category_id');
        $Event->description = $request->input('description');
        $Event->status_id = $request->input('status_id');
        $Event->payment_id = $request->input('payment_id');
        $Event->is_package_program = $request->input('is_package_program');
        $Event->price = $request->input('price');
        $Event->user_reservation_id = $request->input('user_reservation_id');
        $Event->event_poster = $request->input('event_poster');
        $Event->save();
        return redirect()->route('HistoryControllers.index')

                        ->with('success','Events Updated successfully.');
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $event_id
     * @return \Illuminate\Http\Response
     */
    public function destroy($event_id)
    {
        // Event Delete
        $Event = Event::findOrFail($event_id);
        $Event->delete();
        return back()->with('Delete','Events deleted successfully');
    }
}
