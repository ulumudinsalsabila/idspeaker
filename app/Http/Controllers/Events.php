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

class Events extends Controller
{

    /**
     * Display the specified resource.
     *
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        // This query to get Event page //
        $Event = Post::where('slug', '=', $slug)->firstOrFail();
        //To Get All Events
        $TopEvents = Post::latest()->paginate(4);
        //To Get Comments
        $Comments = $Event->Comments;
        //To Get All Clients
        $Clients  =  Client::latest()->paginate(4);
        // To Get Change The Language
        return view('Pages.Events.show',compact('Event','TopEvents','Comments','Clients'));
    }

}
