<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobRequest;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Job::latest();

        if ($request->boolean('high_value')) {
            $query->highValue();
        }

        return view('jobs.index', [
            'jobs' => $query->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View|\Illuminate\Http\RedirectResponse
    {
        if (!auth()->check()) {
            return redirect()->route('guest.bio');
        }
        return view('jobs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreJobRequest $request): RedirectResponse
    {
        if (!auth()->check()) {
            return redirect()->route('guest.bio');
        }
        $job = Job::create($request->validated());

        return redirect()->route('jobs.show', $job)->with('status', 'Job posted successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job): View
    {
        $job->load('comments.commentable'); // Optimize comment loading if user relationship exists on comments, currently polymorphic so partial load

        return view('jobs.show', [
            'job' => $job,
        ]);
    }
}
