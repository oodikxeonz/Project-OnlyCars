<?php

namespace App\Http\Controllers;

use App\Models\Event;       // <- PENTING: import model Event
use App\Models\Gallery;
use App\Models\Merchandise;


class HomeController extends Controller
{
    public function index()
    {
        $events = Event::latest()->take(6)->get();
         $galleries = Gallery::latest()->limit(6)->get();
    $merchandises = Merchandise::latest()->limit(6)->get();

        return view('home', compact('events', 'galleries', 'merchandises'));
    }
}