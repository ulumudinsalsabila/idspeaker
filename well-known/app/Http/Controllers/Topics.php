<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Post;
use App\User;
use Auth;
use App\Topic;

class Topics extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Use pagination instead of all()
        $Topics  = Topic::paginate(10);

        return view('Dashboard.Topics.index', compact('Topics'));
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        // This query to get the slug for Topic
        $Topic = Topic::where('slug', $slug)->firstOrFail();

        return view('Dashboard.Topics.show', compact('Topic'));
    }
}
