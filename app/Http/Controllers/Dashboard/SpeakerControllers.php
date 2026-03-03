<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSpeaker;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\ImageUpload;
use App\User;
use App\Models\Speaker;
use Auth;
use File;
use Validator;
use App\Instagram;

class SpeakerControllers extends Controller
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
    public function index()
    {
        // GET SpeakerControllers
        $SpeakerControllers = Speaker::where('user_id', Auth::user()->user_id)->simplePaginate(10);
        return view('Dashboard.SpeakerControllers.index',compact('SpeakerControllers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.SpeakerControllers.create');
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
            'speaker_name' => 'required',
        ]);

        $imgPath = null;
        if ($request->hasFile('img_speaker') && $request->file('img_speaker')->isValid()) {
            $file = $request->file('img_speaker');
            $imageName = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $imageName);
            $imgPath = 'images/' . $imageName;
        }
        $imgPath = $imgPath ?? ($request->img_speaker ?? '');

        $cvPath = null;
        if ($request->hasFile('cv_file') && $request->file('cv_file')->isValid()) {
            $cvDir = public_path('documents/speakers');
            if (!File::isDirectory($cvDir)) {
                File::makeDirectory($cvDir, 0755, true);
            }
            $cv = $request->file('cv_file');
            $cvName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $cv->getClientOriginalName());
            $cv->move($cvDir, $cvName);
            $cvPath = 'documents/speakers/' . $cvName;
        }

        Speaker::create([
            'speaker_name' => $request->speaker_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'description' => $request->description,
            'short_bio' => $request->short_bio,
            'profession' => $request->profession,
            'instagram' => $request->instagram,
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'linkedin' => $request->linkedin,
            'website' => $request->website,
            'base_price' => $request->base_price,
            'img_speaker' => $imgPath,
            'cv_path' => $cvPath,
            'location' => $request->location,
            'experience_years' => $request->experience_years,
            'user_id' => $request->user_id,
        ]);
        return redirect()->route('SpeakerControllers.index')
            ->with('success', 'Speakers Store successfully.');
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
        $Speaker = Speaker::where('slug', '=', $slug)->firstOrFail();
        //To Get All ImageUpload
        $ImageUpload = ImageUpload::max('id') + 1;
        // GET Cities
        $Cities = Instagram::all();
        
        $user_id = Auth::user()->user_id;
                // check ownership of speaker
        if ($Speaker->user_id != $user_id) {
            return redirect()->route('SpeakerControllers.index')
                        ->with('error','You are not authorized to edit this speaker.');
        }

        return view('Dashboard.SpeakerControllers.edit',compact('Speaker','ImageUpload','Cities'));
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
        // GET Speaker
        $Speaker = Speaker::where('slug', '=', $slug)->firstOrFail();
        // GET request
        $request->validate([
        'speaker_name' => 'required',
        ]);

        $Speaker->speaker_name = $request->input('speaker_name');
        $Speaker->email = $request->input('email');
        $Speaker->phone = $request->input('phone');
        $Speaker->description = $request->input('description');
        $Speaker->short_bio = $request->input('short_bio');
        $Speaker->profession = $request->input('profession');
        $Speaker->instagram = $request->input('instagram');
        $Speaker->facebook = $request->input('facebook');
        $Speaker->twitter = $request->input('twitter');
        $Speaker->linkedin = $request->input('linkedin');
        $Speaker->website = $request->input('website');
        $Speaker->base_price = $request->input('base_price');
        $Speaker->location = $request->input('location');
        $Speaker->experience_years = $request->input('experience_years');

        if ($request->hasFile('img_speaker') && $request->file('img_speaker')->isValid()) {
            $file = $request->file('img_speaker');
            $imageName = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $imageName);
            $Speaker->img_speaker = 'images/' . $imageName;
        } elseif ($request->filled('img_speaker')) {
            $Speaker->img_speaker = $request->input('img_speaker');
        }

        if ($request->hasFile('cv_file') && $request->file('cv_file')->isValid()) {
            $cvDir = public_path('documents/speakers');
            if (!File::isDirectory($cvDir)) {
                File::makeDirectory($cvDir, 0755, true);
            }
            $cv = $request->file('cv_file');
            $cvName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $cv->getClientOriginalName());
            $cv->move($cvDir, $cvName);
            $Speaker->cv_path = 'documents/speakers/' . $cvName;
        }

        $Speaker->save();
        return redirect()->route('SpeakerControllers.index')

                        ->with('success','Speakers Updated successfully.');
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $speaker_id
     * @return \Illuminate\Http\Response
     */
    public function destroy($speaker_id)
    {
        $user_id = auth()->user()->user_id;
        // Speaker Delete
        $Speaker = Speaker::findOrFail($speaker_id);
        
        // check ownership of speaker
        if ($Speaker->user_id != $user_id) {
            return redirect()->route('SpeakerControllers.index')
                        ->with('error','You are not authorized to delete this speaker.');
        }

        $Speaker->delete();
        return back()->with('Delete','Speakers deleted successfully');
    }
}
