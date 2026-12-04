<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // List all active park activities
    public function index()
    {
        $activities = Activity::where('is_active', true)->get();

        return view('activities.index', compact('activities'));
    }

    // Show a single activity
    public function show(string $slug)
    {
        $activity = Activity::where('slug', $slug)->firstOrFail();

        return view('activities.show', compact('activity'));
    }
}
