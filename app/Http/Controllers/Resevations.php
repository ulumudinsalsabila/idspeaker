<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Post;
use App\User;
use Auth;
use App\Reservation;

class Reservations extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Use pagination instead of all()
        $Reservations  = Reservation::paginate(10);

        return view('Dashboard.Reservations.index', compact('Reservations'));
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        // This query to get the slug for Reservation
        $Reservation = Reservation::where('slug', $slug)->firstOrFail();

        return view('Dashboard.Reservations.show', compact('Reservation'));
    }
}
