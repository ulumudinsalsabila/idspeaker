<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Post;
use App\User;
use App\Category;
use App\Comment;
use Auth;
use App\Instagram;
use App\Client;

class Cities extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         //To Get All Cities
        $Cities  =  Instagram::all();
        //To Get All view
        return view('Pages.Cities.index',compact('Cities'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        //To Get All City
        $City = Instagram::where('slug', '=', $slug)->firstOrFail();
        //To Get All Events
        $Events = Post::where('Instagram_id','=', $City->id)->oldest()->paginate(10);
        //To Get All Categories
        $Categories =  Category::all();
        //To Get All view
        return view('Pages.Cities.show',compact('Events','City','Categories'));
    }

}
