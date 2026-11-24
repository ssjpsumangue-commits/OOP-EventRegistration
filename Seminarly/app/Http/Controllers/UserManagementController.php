<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $user = User::where('id', 1)->first();
        $users = User::orderByDesc('created_at')->get();
        return view('user.index', compact('users'));
        // $users = User::all();
        // dd($users);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());    //for checking the inputs provided
        //validate
        $request->validate([
            'fullname' => 'required|string|max:50',
            'email' => 'required|string|email|max:50|unique:users',
            'password' => 'required|string',
            'student_id_no'=> 'nullable|string|max:50',
        ]);

        //save
        User::create([
            'name' => $request->fullname,
            'email' => $request->email,
            'student_no' => $request->student_id_no,
            'password'=> bcrypt($request->password),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User created successfullly.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
        // dd($user); //to check if value is correct

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}