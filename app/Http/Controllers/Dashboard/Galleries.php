<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGallery;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\User; 
use App\Gallery;
use App\ImageUpload;
use Auth;
use File;
use Validator; 

class Galleries extends Controller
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
        $Galleries = Gallery::paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.Galleries.index', compact('Galleries', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.Galleries.create');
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

        $ImageUpload = ImageUpload::max('id');

        Gallery::create([   
            'Title_en' => $request->Title_en, 
            'Title_id' => $request->Title_ar, 
            'body_en' => $request->body_en,
            'position' => $request->position,
            'Title_fr' => $request->Title_fr,
            'body_id' => $request->body_ar,
            'body_fr' => $request->body_fr,
            'ImageUpload_id' => $ImageUpload
        ]);

            return redirect()->route('Galleries.index')

                        ->with('success','Coaches Store successfully.');
    }

   /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {
        //To Get All Gallery 
        $Gallery = Gallery::where('slug', '=', $slug)->firstOrFail();
        $ImageUpload = ImageUpload::max('id') + 1;
        return view('Dashboard.Galleries.edit',compact('Gallery','ImageUpload'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $slug)
    {
        // GET Gallery
        $Gallery = Gallery::where('slug', '=', $slug)->firstOrFail();
        $request->validate([
        'Title_en' => 'required',
        'body_en' => 'required',
        ]);

        $Gallery->Title_ar = $request->input('Title_id');
        $Gallery->Title_en = $request->input('Title_en');
        $Gallery->Title_fr = $request->input('Title_fr');
        $Gallery->body_ar = $request->input('body_id');
        $Gallery->body_en = $request->input('body_en');
        $Gallery->body_fr = $request->input('body_fr');
        $Gallery->position = $request->input('position');
        $Gallery->ImageUpload_id = $request->input('ImageUpload_id');
        $Gallery->save();
        return redirect()->route('Galleries.index')

                        ->with('success','Coaches Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Gallery Delete
        $Gallery = Gallery::findOrFail($id);
        $Gallery->delete();
        return back()->with('Delete','Coaches deleted successfully');
    }
}
