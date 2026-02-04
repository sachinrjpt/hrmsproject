<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeDestination;
use App\Models\EmployeeBranchModel;


class EmployeeBranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = EmployeeBranchModel::latest()->get();
        return view('admin.branch.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          // Validate the incoming request
          $request->validate([
            'branch' => 'required',
            // 'details' => 'required',
            // 'status' => 'required|in:Y,N',
        ]);

        // Insert the data into the database
        EmployeeBranchModel::create([
            'branch' => $request->branch,
            // 'details' => $request->details,
            // 'status' => $request->status,
        ]);
        
        // Redirect with success message
        return redirect()->back()->with('success', 'Branch created successfully!');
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
            'branch' => 'required',
            // 'details' => 'required',
            // 'status' => 'required|in:Y,N',
        ]);

        // Find the record and update it
        $designation = EmployeeBranchModel::findOrFail($id);
        $designation->update([
            'branch' => $request->branch,
            // 'details' => $request->details,
            // 'status' => $request->status,
        ]);
    
        // Redirect with success message
        return redirect()->back()->with('success', 'Branch updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}