<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeDestination;


class Destination extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = EmployeeDestination::latest()->get();
        return view('admin.employees.designation.index',compact('data'));
    }

    public function geteditmodel(Request $request,$id){
        $row = EmployeeDestination::findorfail($id);
        return view('admin.employees.designation.view',compact('row'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        
         

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // Validate the incoming request
         $request->validate([
            'designation' => 'required|string|max:255',
            'band' => 'required|string|max:255',
            'status' => 'required|in:Y,N',
        ]);

        // Insert the data into the database
        EmployeeDestination::create([
            'designation' => $request->designation,
            'band' => $request->band,
            'status' => $request->status,
        ]);

        // Redirect with success message
        return redirect()->back()->with('success', 'Employee designation added successfully!');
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
            'designation' => 'required|string|max:255',
            'band' => 'required|string|max:255',
            'status' => 'required|in:Y,N',
        ]);
    
        // Find the record and update it
        $designation = EmployeeDestination::findOrFail($id);
        $designation->update([
            'designation' => $request->designation,
            'band' => $request->band,
            'status' => $request->status,
        ]);
    
        // Redirect with success message
        return redirect()->back()->with('success', 'Employee designation updated successfully!');
    }

    public function destroy(string $id)
    {
        //
    }
}