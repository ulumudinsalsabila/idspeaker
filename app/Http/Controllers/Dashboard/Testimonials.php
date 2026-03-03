<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AboutTestimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class Testimonials extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $allowed = [10, 25, 50, 100];
        if (!in_array($perPage, $allowed, true)) {
            $perPage = 10;
        }
        $Testimonials = AboutTestimonial::orderBy('sort_order')->orderBy('id')->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.Testimonials.index', compact('Testimonials', 'perPageOptions', 'perPage'));
    }

    public function create()
    {
        return view('Dashboard.Testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'quote' => 'nullable|string',
        ]);
        $imagePath = $this->uploadPhoto($request, 'photo');
        $max = AboutTestimonial::max('sort_order') ?? 0;
        AboutTestimonial::create([
            'name' => $request->name,
            'role' => $request->role,
            'image' => $imagePath,
            'quote' => $request->quote,
            'sort_order' => $max + 1,
        ]);
        return redirect()->route('Testimonials.index')->with('success', __('Testimonial added.'));
    }

    /**
     * Upload testimonial photo; returns path for DB or null.
     */
    private function uploadPhoto(Request $request, string $inputName): ?string
    {
        if (!$request->hasFile($inputName) || !$request->file($inputName)->isValid()) {
            return null;
        }
        $dir = public_path('images/testimonials');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $file = $request->file($inputName);
        $name = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
        $file->move($dir, $name);
        return 'images/testimonials/' . $name;
    }

    public function show($id)
    {
        return redirect()->route('Testimonials.edit', $id);
    }

    public function edit($id)
    {
        $Testimonial = AboutTestimonial::findOrFail($id);
        return view('Dashboard.Testimonials.edit', compact('Testimonial'));
    }

    public function update(Request $request, $id)
    {
        $Testimonial = AboutTestimonial::findOrFail($id);
        $request->validate([
            'name' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'quote' => 'nullable|string',
        ]);
        $imagePath = $this->uploadPhoto($request, 'photo');
        $data = $request->only(['name', 'role', 'quote']);
        if ($imagePath !== null) {
            $data['image'] = $imagePath;
        }
        $Testimonial->update($data);
        return redirect()->route('Testimonials.index')->with('success', __('Testimonial updated.'));
    }

    public function destroy($id)
    {
        AboutTestimonial::findOrFail($id)->delete();
        return redirect()->route('Testimonials.index')->with('Delete', __('Testimonial deleted.'));
    }
}
