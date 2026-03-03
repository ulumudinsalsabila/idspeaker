<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Post;
use App\User;
use Auth;
use App\Category;

class Categories extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Use pagination instead of all()
        $Categories  = Category::paginate(10);

        return view('Dashboard.Categories.index', compact('Categories'));
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        // This query to get the slug for Category
        $Category = Category::where('slug', $slug)->firstOrFail();

        return view('Dashboard.Categories.show', compact('Category'));
    }
}
