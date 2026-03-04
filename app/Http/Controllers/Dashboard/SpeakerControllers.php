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
use App\Models\Topic;
use Auth;
use File;
use Validator;
use App\Instagram;

class SpeakerControllers extends Controller
{
    /** Apakah user saat ini admin (bisa lihat/edit/hapus semua speaker) */
    private function isAdmin()
    {
        $role = Auth::user()->role ?? null;
        if (!$role) {
            return false;
        }
        return $role->group_role === 'superadmin' || $role->role_name === 'Admin';
    }

    /** Normalisasi nominal: hanya angka, untuk disimpan ke base_price */
    private function normalizeBasePrice($value)
    {
        if ($value === null || $value === '') {
            return '';
        }
        $digits = preg_replace('/\D/', '', $value);
        return $digits !== '' ? $digits : '';
    }

    /** Nilai siap simpan ke DB: integer atau null (kolom base_price BIGINT UNSIGNED) */
    private function normalizeBasePriceForDb($value)
    {
        $digits = $this->normalizeBasePrice($value);
        return $digits !== '' ? (int) $digits : null;
    }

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
        // GET SpeakerControllers — admin lihat semua, non-admin hanya yang dibuat sendiri
        $query = Speaker::query();
        if (!$this->isAdmin()) {
            $query->where('user_id', Auth::user()->user_id);
        }
        $perPage = (int) $request->get('per_page', 10);
        $allowed = [10, 25, 50, 100];
        if (!in_array($perPage, $allowed, true)) {
            $perPage = 10;
        }
        $SpeakerControllers = $query->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.SpeakerControllers.index', compact('SpeakerControllers', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $topics = Topic::with('category')->orderBy('topic_name')->get();
        return view('Dashboard.SpeakerControllers.form', compact('topics'));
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
            'speaker_name' => 'required',
            'phone' => 'nullable|string|max:50',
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

        $speaker = Speaker::create([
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
            'youtube' => $request->youtube,
            'website' => $request->website,
            'base_price' => $this->normalizeBasePriceForDb($request->base_price),
            'img_speaker' => $imgPath,
            'cv_path' => $cvPath,
            'location' => $request->location,
            'experience_years' => $request->experience_years,
            'user_id' => $request->user_id,
        ]);

        $topicIds = is_array($request->topic_ids ?? null) ? $request->topic_ids : (array) $request->topic_ids;
        $speaker->topics()->sync(array_map('intval', array_filter($topicIds)));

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
        // Load full speaker (semua kolom) + relasi topics agar form edit terisi lengkap
        $Speaker = Speaker::with('topics')->where('slug', '=', $slug)->firstOrFail();
        $ImageUpload = ImageUpload::max('id') + 1;
        $Cities = Instagram::all();
        $topics = Topic::with('category')->orderBy('topic_name')->get();
        if (!$this->isAdmin()) {
            if ($Speaker->user_id != Auth::user()->user_id) {
                return redirect()->route('SpeakerControllers.index')
                            ->with('error','You are not authorized to edit this speaker.');
            }
        }
        return view('Dashboard.SpeakerControllers.form', compact('Speaker', 'topics'));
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
        $request->validate([
            'speaker_name' => 'required',
            'phone' => 'nullable|string|max:50',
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
        $Speaker->youtube = $request->input('youtube');
        $Speaker->website = $request->input('website');
        $Speaker->base_price = $this->normalizeBasePriceForDb($request->input('base_price'));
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

        $topicIds = is_array($request->topic_ids ?? null) ? $request->topic_ids : (array) $request->topic_ids;
        $Speaker->topics()->sync(array_map('intval', array_filter($topicIds)));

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
        $Speaker = Speaker::findOrFail($speaker_id);
        if (!$this->isAdmin() && $Speaker->user_id != auth()->user()->user_id) {
            return redirect()->route('SpeakerControllers.index')
                        ->with('error','You are not authorized to delete this speaker.');
        }

        $Speaker->delete();
        return back()->with('Delete','Speakers deleted successfully');
    }
}
