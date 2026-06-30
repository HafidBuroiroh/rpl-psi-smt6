<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workplace;
use Illuminate\Http\Request;

class WorkplaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = Workplace::latest()->get();
        return view('workplace.index', compact('dataset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role', 'staff')->latest()->get();
        return view('workplace.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $workplace = Workplace::create([
            'name' => $request->name,
            'description' => $request->description,
            'active' => true,
        ]);

        $workplace->users()->sync($request->input('user_ids', []));

        return redirect()
            ->route(auth()->user()->role . '.workplace.index')
            ->with('success', 'Workplace created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $detaildata = Workplace::with('users')->findOrFail($id);
        $users = User::where('role', 'staff')->latest()->get();
        return view('workplace.detail', compact('detaildata', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Workplace $workplace)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'active'      => 'required|boolean',
            'user_ids'    => 'nullable|array',
            'user_ids.*'  => 'exists:users,id',
        ]);

        $workplace = Workplace::findOrFail($id);

        $workplace->update([
            'name'        => $request->name,
            'description' => $request->description,
            'active'      => $request->active,
        ]);

        $workplace->users()->sync($request->input('user_ids', []));

        // 5. Redirect kembali dengan pesan sukses
        return redirect()
            ->route(auth()->user()->role . '.workplace.index')
            ->with('success', 'Workplace updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Workplace::findOrFail($id);

        $data->delete();

        return redirect()->route($this->role().'.workplace.index')->with('success', 'Data deleted successfully');
    }
    public function archive($id)
    {
        $data = Workplace::findOrFail($id);

        $data->update([
            'active' => false
        ]);

        return redirect()->back()
            ->with('success', 'Data archived successfully');
    }
}
