<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = User::orderBy('status', 'desc')->latest()->get();
        return view('user.index', compact('dataset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'phone_number' => 'required|string|max:20',
            'role' => 'required|in:admin,pic,staff,guest',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, 
            'phone_number' => $request->phone_number,
            'role' => $request->role,
            'status' => 'active',
        ]);

        return redirect()
            ->route(auth()->user()->role . '.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $detaildata = User::findOrFail($id);
        return view('user.detail');
    }
    public function changePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($id);

        $user->password = $request->password;

        $user->save();

        return back()->with(
            'success',
            'Password updated successfully.'
        );
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == auth()->id()) {
            return back()->with(
                'error',
                'You cannot deactivate your own account.'
            );
        }

        $user->status = $user->status == 'active'
            ? 'nonactive'
            : 'active';

        $user->save();

        return back()->with(
            'success',
            'User status updated successfully.'
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $cr)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $cr)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $cr)
    {
        //
    }
}
