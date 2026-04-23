<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AboutMain;
use App\Models\AboutMainTranslation;
use App\Models\AboutStory;
use App\Models\AboutStoryTranslation;
use App\Models\AboutTestimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        DB::transaction(function () use ($request) {

            $main = AboutMain::first();

            if (!$main) {
                $main = AboutMain::create();
            }

            foreach (['id', 'en'] as $locale) {
                AboutMainTranslation::updateOrCreate(
                    [
                        'about_main_id' => $main->id,
                        'locale' => $locale
                    ],
                    [
                        'breadcrumb_title'     => $request->input("breadcrumb_title_$locale"),
                        'section_title'        => $request->input("section_title_$locale"),
                        'section_content'      => $request->input("section_content_$locale"),
                        'story_title'          => $request->input("story_title_$locale"),
                        'story_subtitle'       => $request->input("story_subtitle_$locale"),
                        'testimonial_title'    => $request->input("testimonial_title_$locale"),
                        'testimonial_subtitle' => $request->input("testimonial_subtitle_$locale"),
                    ]
                );
            }
        });

        return redirect()->route('About.edit')
            ->with('success', __('About page content updated.'));
    }

    /*
    |--------------------------------------------------------------------------
    | Story Management Functions
    |--------------------------------------------------------------------------
    |
    | This section handles CRUD operations for About Story data.
    | It includes creating, updating, retrieving, and deleting
    | story items along with their multi-language translations.
    |
    | Each story supports multiple locales (e.g., ID and EN),
    | where translatable fields such as title and description
    | are stored in a separate translation table.
    |
    */

    public function storeStory(Request $request)
    {
        $request->validate([
            'year' => 'nullable|string|max:20',
            'title_id' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_id' => 'nullable|string',
            'description_en' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {

            $max = AboutStory::max('sort_order') ?? 0;

            $story = AboutStory::create([
                'year' => $request->year,
                'sort_order' => $max + 1,
            ]);

            foreach (['id','en'] as $locale) {
                AboutStoryTranslation::create([
                    'about_story_id' => $story->id,
                    'locale' => $locale,
                    'title' => $request->input("title_$locale"),
                    'description' => $request->input("description_$locale"),
                ]);
            }
        });

        return redirect()->route('About.edit')
            ->with('success', __('Story item added.'));
    }

    public function editStory($id)
    {
        $story = AboutStory::with('translations')->findOrFail($id);

        return response()->json([
            'id' => $story->id,
            'year' => $story->year,
            'translations' => $story->translations->keyBy('locale')
        ]);
    }

    public function updateStory(Request $request, $id)
    {
        $request->validate([
            'year' => 'nullable|string|max:20',
            'title_id' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_id' => 'nullable|string',
            'description_en' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $id) {

            $story = AboutStory::findOrFail($id);

            $story->update([
                'year' => $request->year,
            ]);

            foreach (['id','en'] as $locale) {
                AboutStoryTranslation::updateOrCreate(
                    [
                        'about_story_id' => $story->id,
                        'locale' => $locale
                    ],
                    [
                        'title' => $request->input("title_$locale"),
                        'description' => $request->input("description_$locale"),
                    ]
                );
            }
        });

        return redirect()->route('About.edit')
            ->with('success', __('Story item updated.'));
    }

    public function destroyStory($id)
    {
        AboutStory::findOrFail($id)->delete(); // auto cascade ke translations
        return redirect()->route('About.edit')
            ->with('success', __('Story item deleted.'));
    }

    /*
    |-------------------------- END ------------------------------------------------
    */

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
