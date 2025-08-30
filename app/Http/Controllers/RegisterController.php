<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index ()
    {
        //
    }

    /**
     * Show the forms for creating a new resource.
     */
    public function create ()
    {
        return view ('Auth.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store (Request $request)
    {
        // validate user
        $userAttribute = $request->validate ([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', Password::min (8), 'confirmed'],
        ]);
        // validate employee
        $employeeAttribute = $request->validate ([
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['required', File::types (['jpg', 'jpeg', 'png', 'webp']), 'mimes:jpg,jpeg,png'],
        ]);
        $user = User::create ($userAttribute);
        // convert image to patch
        $logoPath = $request->logo->store('logos');

        $user->employee()->create([
            'name' => $employeeAttribute['name'],
            'logo' => $logoPath,
        ]);


        // login to user
        Auth::login($user);
        // redirect to home page
        return redirect ('/');
    }

    /**
     * Display the specified resource.
     */
    public function show (string $id)
    {
        //
    }

    /**
     * Show the forms for editing the specified resource.
     */
    public function edit (string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update (Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy (string $id)
    {
        //
    }
}
