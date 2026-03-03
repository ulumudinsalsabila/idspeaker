<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AboutMain;
use App\Models\AboutStory;
use App\Models\AboutTestimonial;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function edit()
    {
        $main = AboutMain::getContent();
        $stories = AboutStory::ordered();
        $testimonials = AboutTestimonial::ordered();
        return view('Dashboard.About.edit', compact('main', 'stories', 'testimonials'));
    }

    public function updateMain(Request $request)
    {
        $main = AboutMain::first();
        if (!$main) {
            $main = new AboutMain();
        }
        $main->fill($request->only([
            'breadcrumb_title', 'section_title', 'section_content',
            'story_title', 'story_subtitle', 'testimonial_title', 'testimonial_subtitle'
        ]));
        $main->save();
        return redirect()->route('About.edit')->with('success', __('About page content updated.'));
    }

    public function storeStory(Request $request)
    {
        $request->validate([
            'year' => 'nullable|string|max:20',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        $max = AboutStory::max('sort_order') ?? 0;
        AboutStory::create([
            'year' => $request->year,
            'title' => $request->title,
            'description' => $request->description,
            'sort_order' => $max + 1,
        ]);
        return redirect()->route('About.edit')->with('success', __('Story item added.'));
    }

    public function editStory($id)
    {
        $item = AboutStory::findOrFail($id);
        return view('Dashboard.About.editStory', compact('item'));
    }

    public function updateStory(Request $request, $id)
    {
        $item = AboutStory::findOrFail($id);
        $request->validate([
            'year' => 'nullable|string|max:20',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        $item->update($request->only(['year', 'title', 'description']));
        return redirect()->route('About.edit')->with('success', __('Story item updated.'));
    }

    public function destroyStory($id)
    {
        AboutStory::findOrFail($id)->delete();
        return redirect()->route('About.edit')->with('success', __('Story item deleted.'));
    }

    public function storeTestimonial(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:500',
            'quote' => 'nullable|string',
        ]);
        $max = AboutTestimonial::max('sort_order') ?? 0;
        AboutTestimonial::create([
            'name' => $request->name,
            'role' => $request->role,
            'image' => $request->image,
            'quote' => $request->quote,
            'sort_order' => $max + 1,
        ]);
        return redirect()->route('About.edit')->with('success', __('Testimonial added.'));
    }

    public function editTestimonial($id)
    {
        $item = AboutTestimonial::findOrFail($id);
        return view('Dashboard.About.editTestimonial', compact('item'));
    }

    public function updateTestimonial(Request $request, $id)
    {
        $item = AboutTestimonial::findOrFail($id);
        $request->validate([
            'name' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:500',
            'quote' => 'nullable|string',
        ]);
        $item->update($request->only(['name', 'role', 'image', 'quote']));
        return redirect()->route('About.edit')->with('success', __('Testimonial updated.'));
    }

    public function destroyTestimonial($id)
    {
        AboutTestimonial::findOrFail($id)->delete();
        return redirect()->route('About.edit')->with('success', __('Testimonial deleted.'));
    }
}
