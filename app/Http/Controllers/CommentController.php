<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Job $job): RedirectResponse
    {
        $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $job->comments()->create([
            'body' => $request->string('body'),
            'user_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Comment added!');
    }
}
