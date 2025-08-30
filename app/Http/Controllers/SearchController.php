<?php

namespace App\Http\Controllers;

use App\Models\Jobs;

class SearchController extends Controller
{
    // search function
    public function __invoke ()
    {
        //  dd ("Sokrong, I LOVE YOU❤️");
        $job = Jobs::query ()->with (['employee', 'tags']
        )->where ('name', 'like', '%' . request ('query') . '%')->get ();

        return view ('results', ['jobs' => $job]);
    }
}
