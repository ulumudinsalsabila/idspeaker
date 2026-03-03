<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategory;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\User;
use App\Category;
use Auth;
use File;
use Validator;

class Categories extends Controller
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
        $Categories = Category::paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.Categories.index', compact('Categories', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET Categories create
        return view('Dashboard.Categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
        'Title_en' => 'required',
        'body_en' => 'required',
        ]);

        Category::create([
            'Title_id' => $request->Title_id,
            'Title_en' => $request->Title_en,
            'Title_fr' => $request->Title_fr,
            'body_id' => $request->body_id,
            'body_en' => $request->body_en,
            'body_fr' => $request->body_fr,
        ]);
        return redirect()->route('Categories.index')

                        ->with('success','Category Store successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {
        //To Get  Category
        $Category = Category::where('slug', '=', $slug)->firstOrFail();
        return view('Dashboard.Categories.edit',compact('Category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $slug)
    {
        // GET Post
        $Category = Category::where('slug', '=', $slug)->firstOrFail();
        // GET validate
        $request->validate([
         'Title_en' => 'required',
         'body_en' => 'required',
        ]);
        $Category->Title_id = $request->input('Title_id');
        $Category->Title_en = $request->input('Title_en');
        $Category->Title_fr = $request->input('Title_fr');
        $Category->body_id = $request->input('body_id');
        $Category->body_en = $request->input('body_en');
        $Category->body_fr = $request->input('body_fr');
        $Category->save();
        return redirect()->route('Categories.index')

                        ->with('success','Category Updated successfully.');
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Category Delete
        $Category = Category::findOrFail($id);
        $Category->delete();
        return back()->with('Delete','Category deleted successfully');
    }
}
