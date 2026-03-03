<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategory;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\ImageUpload;
use App\User;
use App\Models\Category;
use Auth;
use File;
use Validator;
use App\Instagram;

class CategoryControllers extends Controller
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
        $CategoryControllers = Category::paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.CategoryControllers.index', compact('CategoryControllers', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.CategoryControllers.create');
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
        'category_name' => 'required',
        ]);

        Category::create([
            'category_name' => $request->category_name,
        ]);
            return redirect()->route('CategoryControllers.index')
                        ->with('success','Categories Store successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {
        //To Get All Categorys
        $Category = Category::where('slug', '=', $slug)->firstOrFail();
        //To Get All ImageUpload
        $ImageUpload = ImageUpload::max('id') + 1;
        // GET Cities
        $Cities = Instagram::all();
        return view('Dashboard.CategoryControllers.edit',compact('Category','ImageUpload','Cities'));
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
        // GET Category
        $Category = Category::where('slug', '=', $slug)->firstOrFail();
        // GET request
        $request->validate([
        'category_name' => 'required',
        ]);

        $Category->category_name = $request->input('category_name');
        $Category->save();
        return redirect()->route('CategoryControllers.index')

                        ->with('success','Categories Updated successfully.');
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $Category_id
     * @return \Illuminate\Http\Response
     */
    public function destroy($category_id)
    {
        // Category Delete
        $Category = Category::findOrFail($category_id);
        $Category->delete();
        return back()->with('Delete','Categories deleted successfully');
    }
}
