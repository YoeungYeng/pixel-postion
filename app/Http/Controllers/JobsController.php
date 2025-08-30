<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateJobsRequest;
use App\Models\Jobs;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

//use Illuminate\Support\Facades\Request;

class JobsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index ()
    {
        $jobs = Jobs::latest()->with(['employee', 'tags'])->get()->groupBy('featured');
        return view ('job.index', [
            'featuredJobs' => $jobs[0],
            'jobs' => $jobs[1],
            'tags' => Tag::all ()
        ]);
    }


    /**
     * Show the forms for creating a new resource.
     */
    public function create ()
    {

        return view ('job.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store (Request $request)
    {
        // validate
        $attributes = request ()->validate ([
            'title' => ['required'],
            'salary' => ['required'],
            'location' => ['required'],
            'schedule' => ['required', Rule::in (['Part Time', 'Full Time'])],
            'url' => ['required', 'active_url'],
            'tags' => ['nullable']
        ]);
//        $attributes['featured'] = $request->has('featured');
        $attributes['featured'] = $request->has ('featured');
        $job = Auth::user()->employee->jobs()->create(Arr::except($attributes, 'tags'));

        // check
        if ($attributes['tags'] ?? false) {
            foreach (explode (',', $attributes['tags']) as $tag) {
                $job->tag ($tag); // result: ['php', 'laravel', 'vue']
            }
        }

        return redirect ('/');
    }

    /**
     * Display the specified resource.
     */
    public function show (Jobs $jobs)
    {
        //
    }

    /**
     * Show the forms for editing the specified resource.
     */
    public function edit (Jobs $jobs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update (UpdateJobsRequest $request, Jobs $jobs)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy (Jobs $jobs)
    {
        //
    }
}
