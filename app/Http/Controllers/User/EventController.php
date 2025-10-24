<?php
namespace App\Http\Controllers\User;

use App\Models\Event;
use App\Http\Controllers\Controller;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('user.events.index', compact('events'));
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('user.events.show', compact('event'));
    }

}