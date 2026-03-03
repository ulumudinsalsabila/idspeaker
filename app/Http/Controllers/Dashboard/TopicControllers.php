<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTopic;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\ImageUpload;
use App\User;
use App\Models\Topic;
use App\Models\Category;
use Auth;
use File;
use Validator;
use App\Instagram;

class TopicControllers extends Controller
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
        $TopicControllers = Topic::with('category')->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.TopicControllers.index', compact('TopicControllers', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.TopicControllers.create');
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
        'topic_name' => 'required',
        ]);

        Topic::create([
            'topic_name' => $request->topic_name,
            'category_id' => $request->category_id,
        ]);
            return redirect()->route('TopicControllers.index')
                        ->with('success','Topics Store successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {
        //To Get All Topics
        $Topic = Topic::with('category')->where('slug', '=', $slug)->firstOrFail();
        //To Get All ImageUpload
        $ImageUpload = ImageUpload::max('id') + 1;
        // GET Cities
        $Cities = Instagram::all();
        $categories = Category::all();
        return view('Dashboard.TopicControllers.edit',compact('Topic','ImageUpload','Cities','categories'));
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
        'topic_name' => 'required',
        ]);

        $Topic->topic_name = $request->input('topic_name');
        $Topic->category_id = $request->input('category_id');
        $Topic->save();
        return redirect()->route('TopicControllers.index')

                        ->with('success','Topics Updated successfully.');
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $topic_id
     * @return \Illuminate\Http\Response
     */
    public function destroy($topic_id)
    {
        // Topic Delete
        $Topic = Topic::findOrFail($topic_id);
        $Topic->delete();
        return back()->with('Delete','Topics deleted successfully');
    }
}
