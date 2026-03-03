<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePost;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\ImageUpload;
use App\User; 
use App\Client; 
use App\Post; 
use App\Category;
use App\Instagram;
use Auth;
use File;
use Validator;

class Posts extends Controller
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
        $Posts = Post::latest()->with('Category')->with('User')->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.Posts.index', compact('Posts', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET Users
        $Users = User::all();
        // GET Categores
        $Categores = Category::all();
         // GET Cities
        $Cities = Instagram::all();
        return view('Dashboard.Posts.create',compact('Users','Categores','Cities'));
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
        'author_id' => 'required',
        'category_id' => 'required',
        'Title_en' => 'required',
        'body_en' => 'required',
        'meta_description' => 'required',
        'meta_keywords' => 'required',
        ]);

        $ImageUpload = ImageUpload::max('id');
        Post::create([
            'author_id' => $request->author_id,  
            'category_id' => $request->category_id,   
            'Title_id' => $request->Title_ar,  
            'Title_en' => $request->Title_en, 
            'Title_fr' => $request->Title_fr,
            'body_id' => $request->body_ar,  
            'body_en' => $request->body_en,
            'body_fr' => $request->body_fr, 
            'meta_description' => $request->meta_description,  
            'meta_keywords' => $request->meta_keywords,
            'start' => $request->start,
            'end' => $request->end, 
            'Instagram_id' => $request->Instagram_id,
            'video' => $request->video,
            'adress' => $request->adress,
            'phone' => $request->phone,
            'price' => $request->price,
            'qr' => $request->qr,
            'featured' => $request->featured,
            'ImageUpload_id' => $ImageUpload
        ]);

            return redirect()->route('Posts.index')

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
        //To Get All Post 
        $Post = Post::where('slug', '=', $slug)->firstOrFail();
        // Users
        $Users = User::all();
        // Categores
        $Categores = Category::all();
        // ImageUpload
        $ImageUpload = ImageUpload::max('id') + 1;
        // GET Cities
        $Cities = Instagram::all();
        return view('Dashboard.Posts.edit',compact('Post','Users','Categores','ImageUpload','Cities'));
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
        $Post = Post::where('slug', '=', $slug)->firstOrFail();
        // GET validate
        $data = $request->validate([
        'author_id' => 'required',
        'category_id' => 'required',
        'Title_en' => 'required',
        'body_en' => 'required',
        'meta_description' => 'required',
        'meta_keywords' => 'required',
        ]);

        $Post->author_id = $request->input('author_id');
        $Post->category_id = $request->input('category_id');
        $Post->Title_ar = $request->input('Title_id');
        $Post->Title_en = $request->input('Title_en');
        $Post->Title_fr = $request->input('Title_fr');
        $Post->body_ar = $request->input('body_id');
        $Post->body_en = $request->input('body_en');
        $Post->body_fr = $request->input('body_fr');
        $Post->meta_description = $request->input('meta_description');
        $Post->meta_keywords = $request->input('meta_keywords');
        $Post->start = $request->input('start');
        $Post->end = $request->input('end');
        $Post->Instagram_id = $request->input('Instagram_id');
        $Post->video = $request->input('video');
        $Post->adress = $request->input('adress');
        $Post->phone = $request->input('phone');
        $Post->price = $request->input('price');
        $Post->qr = $request->input('qr');
        $Post->ImageUpload_id = $request->input('ImageUpload_id');
        $Post->save();
        return redirect()->route('Posts.index')

                        ->with('success','Events Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Post Delete
        $Post = Post::findOrFail($id);
        $Post->delete();
        return back()->with('Delete','Events deleted successfully');
    }
}
