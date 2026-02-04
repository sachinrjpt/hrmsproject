<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Portfolio;


class Portfoliocontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Portfolio::with('department_r')->latest()->get();
        return view('admin.portfolio.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'name' => 'required',
            'department' => 'required',
            'status' => 'required|in:Y,N',
        ]);

        // Insert the data into the database
        Portfolio::create([
            'name' => $request->name,
            'department' => $request->department,
            'status' => $request->status,
        ]);
        // Redirect with success message
        return redirect()->back()->with('success', 'Portfolio created successfully!');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         // Validate the incoming request
         $request->validate([
            'name' => 'required',
            'department' => 'required',
            'status' => 'required|in:Y,N',
        ]);
    
        // Find the record and update it
        $row = Portfolio::findOrFail($id);
        $row->update([
            'name' => $request->name,
            'department' => $request->department,
            'status' => $request->status,
        ]);
    
        // Redirect with success message
        return redirect()->back()->with('success', 'Employee designation updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}