<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Appstract\Options\Option;
use Illuminate\Support\Str;

class Settings extends Controller
{
    /** Key names that store image path/URL (value will be set from upload if file is sent). */
    protected function isImageKey(string $key): bool
    {
        return Str::endsWith($key, 'Image') || in_array($key, ['logo', 'SiteLogoWhite', 'Favicon', 'coverSettings', 'coversettings', 'coveruser', 'covernew', 'covermessage', 'coveradvertisement', 'coverinstagram'], true);
    }

    /** Upload image and return path relative to public (e.g. uploads/options/xxx.jpg). */
    protected function uploadOptionImage(Request $request): ?string
    {
        $file = $request->file('image_upload');
        if (!$file || !$file->isValid()) {
            return null;
        }
        $request->validate([
            'image_upload' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:5120',
        ]);
        $dir = 'uploads/options';
        $path = public_path($dir);
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
        $name = Str::random(16) . '.' . $file->getClientOriginalExtension();
        $file->move($path, $name);
        return $dir . '/' . $name;
    }
    /**
     * Display a listing of options (site settings).
     */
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
        $Settings = Option::orderBy('key')->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.Settings.index', compact('Settings', 'perPageOptions', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.Settings.create');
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
            'key' => 'required|unique:options|max:255',
        ]);

        $value = $request->input('value');
        if ($request->hasFile('image_upload')) {
            $path = $this->uploadOptionImage($request);
            if ($path) {
                $value = $path;
            }
        }
        if ($value === null || $value === '') {
            return back()->withErrors(['value' => __('Value or image upload is required.')])->withInput();
        }

        Option::create([
            'key'   => $request->key,
            'value' => $value,
        ]);
        return redirect()->route('Settings.index')
            ->with('success', __('Option created successfully.'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //To Get All Option 
        $Option = Option::where('id', '=', $id)->firstOrFail();
        return view('Dashboard.Settings.edit',compact('Option'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $Option = Option::where('id', '=', $id)->firstOrFail();
        $request->validate([
            'key' => 'required|max:255|unique:options,key,' . $id,
        ]);

        $value = $request->input('value');
        if ($request->hasFile('image_upload')) {
            $path = $this->uploadOptionImage($request);
            if ($path) {
                $value = $path;
            }
        }
        if ($value === null || $value === '') {
            return back()->withErrors(['value' => __('Value or image upload is required.')])->withInput();
        }

        $Option->key = $request->input('key');
        $Option->value = $value;
        $Option->save();
        return redirect()->route('Settings.index')
            ->with('success', __('Option updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
      public function destroy($id)
    {
        // Option Delete
        $Option = Option::findOrFail($id);
        $Option->delete();
        return back()->with('Delete', __('Option deleted successfully.'));
    }
}
