<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTopic;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\User;
use App\Topic;
use Auth;
use File;
use Validator;

class Topics extends Controller
{


    /**
     * Show the middleware dashboard Super-Admin.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function __construct()
    {
        $this->middleware(['auth','role_or_permission:Super-Admin|edit articles']);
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
        $Topics = Topic::paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.Topics.index', compact('Topics', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.Topics.create');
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
        'Title_en' => 'required',
        'body_en' => 'required',
        ]);

        Topic::create([
            'Title_id' => $request->Title_id,
            'Title_en' => $request->Title_en,
            'Title_fr' => $request->Title_fr,
            'body_id' => $request->body_id,
            'body_en' => $request->body_en,
            'body_fr' => $request->body_fr,
            'category' => $request->category,
            'type' => $request->type
        ]);
            return redirect()->route('Topics.index')
                        ->with('success','Topic Store successfully.');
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
        $Topic = Topic::where('slug', '=', $slug)->firstOrFail();
        return view('Dashboard.Topics.edit',compact('Topic'));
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
        // GET Topic
        $Topic = Topic::where('slug', '=', $slug)->firstOrFail();
        // GET request
        $request->validate([
        'Title_en' => 'required',
        'body_en' => 'required',
        ]);

        $Topic->Title_id = $request->input('Title_id');
        $Topic->Title_en = $request->input('Title_en');
        $Topic->Title_fr = $request->input('Title_fr');
        $Topic->body_id = $request->input('body_id');
        $Topic->body_en = $request->input('body_en');
        $Topic->body_fr = $request->input('body_fr');
        $Topic->category = $request->input('category');
        $Topic->type = $request->input('type');
        $Topic->save();
        return redirect()->route('Topics.index')

                        ->with('success','Topic Updated successfully.');
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Topic Delete
        $Topic = Topic::findOrFail($id);
        $Topic->delete();
        return back()->with('Delete','Topic deleted successfully');
    }
}
