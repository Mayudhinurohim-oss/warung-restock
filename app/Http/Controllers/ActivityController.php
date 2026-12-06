<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('user');

        if ($request->filled('search')) {

            $query->where(function ($q) use ($request) {

                $q->where('description', 'like', '%' . $request->search . '%')
                  ->orWhere('module', 'like', '%' . $request->search . '%')
                  ->orWhere('activity', 'like', '%' . $request->search . '%');

            });

        }

        if ($request->filled('activity')) {

            $query->where('activity', $request->activity);

        }

        $activities = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'activities.index',
            compact('activities')
        );
    }
}