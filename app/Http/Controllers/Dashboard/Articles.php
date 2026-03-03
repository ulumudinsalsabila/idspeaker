<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Articles extends Controller
{
    public function index(Request $request)
    {
        $query = Article::query()->with('author');

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($qry) use ($q) {
                $qry->where('title', 'like', "%{$q}%")
                    ->orWhere('excerpt', 'like', "%{$q}%");
            });
        }

        $perPage = (int) $request->get('per_page', 10);
        $allowed = [10, 25, 50, 100];
        if (!in_array($perPage, $allowed, true)) {
            $perPage = 10;
        }
        $Articles = $query->latest('published_at')->latest()->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        return view('Dashboard.Articles.index', compact('Articles', 'perPageOptions', 'perPage'));
    }

    public function create()
    {
        $Users = User::orderBy('fullname')->get(['user_id', 'fullname', 'user_name']);
        return view('Dashboard.Articles.create', compact('Users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'author_id' => 'nullable|string|exists:tbl_user,user_id',
            'published_at' => 'nullable|date',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
        ]);

        $slug = Str::slug($request->title);
        if (Article::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }

        Article::create([
            'title' => $request->title,
            'slug' => $slug,
            'excerpt' => $request->excerpt,
            'body' => $request->body,
            'image' => $request->image,
            'author_id' => $request->author_id ?: (auth()->check() ? auth()->user()->user_id ?? null : null),
            'published_at' => $request->published_at,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
        ]);

        return redirect()->route('Articles.index')->with('success', __('Article saved.'));
    }

    public function show($id)
    {
        return redirect()->route('Articles.edit', $id);
    }

    public function edit($id)
    {
        $Article = Article::findOrFail($id);
        $Users = User::orderBy('fullname')->get(['user_id', 'fullname', 'user_name']);
        return view('Dashboard.Articles.edit', compact('Article', 'Users'));
    }

    public function update(Request $request, $id)
    {
        $Article = Article::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'author_id' => 'nullable|string|exists:tbl_user,user_id',
            'published_at' => 'nullable|date',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
        ]);

        $slug = Str::slug($request->title);
        if ($slug !== $Article->slug && Article::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }

        $Article->update([
            'title' => $request->title,
            'slug' => $slug,
            'excerpt' => $request->excerpt,
            'body' => $request->body,
            'image' => $request->image,
            'author_id' => $request->author_id,
            'published_at' => $request->published_at,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
        ]);

        return redirect()->route('Articles.index')->with('success', __('Article updated.'));
    }

    public function destroy($id)
    {
        Article::findOrFail($id)->delete();
        return redirect()->route('Articles.index')->with('Delete', __('Article deleted.'));
    }
}
