<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClient;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\ImageUpload;
use App\User;
use App\Client;
use Auth;
use File;
use Validator;
use App\Instagram;

class Clients extends Controller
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
        $Clients = Client::paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.Clients.index', compact('Clients', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.Clients.create');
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
        Client::create([
            'Title_id' => $request->Title_id,
            'Title_en' => $request->Title_en,
            'Title_fr' => $request->Title_fr,
            'body_id' => $request->body_id,
            'body_en' => $request->body_en,
            'body_fr' => $request->body_fr,
            'description_id' => $request->description_id,
            'description_en' => $request->description_en,
            'description_fr' => $request->description_fr,
            'instagram' => $request->instagram,
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'linkedin' => $request->linkedin,
            'tag' => $request->tag,
            'ImageUpload_id' => $ImageUpload
        ]);
            return redirect()->route('Clients.index')
                        ->with('success','Speakers Store successfully.');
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
        $Client = Client::where('slug', '=', $slug)->firstOrFail();
        //To Get All ImageUpload
        $ImageUpload = ImageUpload::max('id') + 1;
        // GET Cities
        $Cities = Instagram::all();
        return view('Dashboard.Clients.edit',compact('Client','ImageUpload','Cities'));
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
        // GET Client
        $Client = Client::where('slug', '=', $slug)->firstOrFail();
        // GET request
        $request->validate([
        'Title_en' => 'required',
        'body_en' => 'required',
        ]);

        $Client->Title_id = $request->input('Title_id');
        $Client->Title_en = $request->input('Title_en');
        $Client->Title_fr = $request->input('Title_fr');
        $Client->body_id = $request->input('body_id');
        $Client->body_en = $request->input('body_en');
        $Client->body_fr = $request->input('body_fr');
        $Client->description_id = $request->input('description_id');
        $Client->description_en = $request->input('description_en');
        $Client->description_fr = $request->input('description_fr');
        $Client->instagram = $request->input('instagram');
        $Client->facebook = $request->input('facebook');
        $Client->twitter = $request->input('twitter');
        $Client->linkedin = $request->input('linkedin');
        $Client->tag = $request->input('tag');
        $Client->ImageUpload_id = $request->input('ImageUpload_id');
        $Client->save();
        return redirect()->route('Clients.index')

                        ->with('success','Speakers Updated successfully.');
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Client Delete
        $Client = Client::findOrFail($id);
        $Client->delete();
        return back()->with('Delete','Speakers deleted successfully');
    }
}
