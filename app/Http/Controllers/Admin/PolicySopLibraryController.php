<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PolicySopLibrary;
use App\Models\PoliciesCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PolicySopLibraryController extends Controller
{
    //  public function __construct()
    // {
    //     $this->middleware('auth:employee');
    // }
    /**
     * Display a listing of the resource.
     */
 public function index()
{
    $user = Auth::user() ?? Auth::guard('employee')->user();
    $query = PolicySopLibrary::with('uploader', 'category')->orderBy('id', 'desc');
    if ($user && isset($user->role) && $user->role === 'superadmin') {
    }
    else if ($user && isset($user->designation)) {
        if ($user->designation != 2) {
            $query->where('status', 'Published');
        }
    }
    else {
        $query->where('status', 'not_a_valid_status'); // This will return an empty result.
    }

    $data = $query->get();
    
    $categories = PoliciesCategory::all();
    $userDesignation = isset($user->designation) ? $user->designation : null;

    return view('admin.policy.policy_sop_library', compact('data', 'categories', 'userDesignation'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('policy_sop_library.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userDesignation = Auth::guard('employee')->user()->designation ?? null;

        if ($userDesignation != 2) {
            return redirect()->route('policy_sop_library.index')->with('error', 'You do not have permission to add documents.');
        }

        $request->validate([
            'document_title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'upload_file' => 'required|file|mimes:pdf,docx,xls,xlsx|max:10240', // 10MB = 10240 KB
            'document_language' => ['required', Rule::in(['English', 'Gujarati', 'Hindi', 'Other'])],
            'category_id' => 'required|exists:policies_categories,id',
            'version' => 'nullable|string|max:255',
            'status' => ['required', Rule::in(['Draft', 'Published'])],
        ]);

        $uploadedById = Auth::guard('employee')->id();

        $filePath = null;
        if ($request->hasFile('upload_file')) {
            $file = $request->file('upload_file');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('public/policy_sop_files', $fileName);
        }

        PolicySopLibrary::create([
            'document_title' => $request->document_title,
            'description' => $request->description,
            'file_path' => $filePath,
            'document_language' => $request->document_language,
            'category_id' => $request->category_id,
            'version' => $request->version,
            'status' => $request->status,
            'uploaded_by' => $uploadedById,
            'upload_date' => now(),
        ]);

        return redirect()->route('policy_sop_library.index')->with('success', 'Policy/SOP added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('policy_sop_library.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $userDesignation = Auth::guard('employee')->user()->designation ?? null;

        // Check if the user has permission to edit (designation is 2)
        if ($userDesignation != 2) {
            return response()->json(['error' => 'You do not have permission to edit documents.'], 403);
        }

        $policySop = PolicySopLibrary::findOrFail($id);
        return response()->json($policySop);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $userDesignation = Auth::guard('employee')->user()->designation ?? null;

        // Check if the user has permission (designation is 2)
        if ($userDesignation != 2) {
            return redirect()->route('policy_sop_library.index')->with('error', 'You do not have permission to update documents.');
        }

        $policySop = PolicySopLibrary::findOrFail($id);

        $request->validate([
            'document_title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'upload_file' => 'nullable|file|mimes:pdf,docx,xls,xlsx|max:10240',
            'document_language' => ['required', Rule::in(['English', 'Gujarati', 'Hindi', 'Other'])],
            'category_id' => 'required|exists:policies_categories,id',
            'version' => 'nullable|string|max:255',
            'status' => ['required', Rule::in(['Draft', 'Published'])],
        ]);

        $uploadedById = Auth::guard('employee')->id();

        $filePath = $policySop->file_path;
        if ($request->hasFile('upload_file')) {
            if ($filePath && Storage::exists($filePath)) {
                Storage::delete($filePath);
            }
            $file = $request->file('upload_file');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('public/policy_sop_files', $fileName);
        }

        $policySop->update([
            'document_title' => $request->document_title,
            'description' => $request->description,
            'file_path' => $filePath,
            'document_language' => $request->document_language,
            'category_id' => $request->category_id,
            'version' => $request->version,
            'status' => $request->status,
            'uploaded_by' => $uploadedById,
        ]);

        return redirect()->route('policy_sop_library.index')->with('success', 'Policy/SOP updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $userDesignation = Auth::guard('employee')->user()->designation ?? null;

        // Check if the user has permission to delete (designation is 2)
        if ($userDesignation != 2) {
            return redirect()->route('policy_sop_library.index')->with('error', 'You do not have permission to delete documents.');
        }

        $policySop = PolicySopLibrary::findOrFail($id);

        if ($policySop->file_path && Storage::exists($policySop->file_path)) {
            Storage::delete($policySop->file_path);
        }

        $policySop->delete();

        return redirect()->route('policy_sop_library.index')->with('success', 'Policy/SOP deleted successfully!');
    }
    
 


public function storeSuggestion(Request $request)
{
    $request->validate([
        'document_id' => 'required|exists:policy_sop_libraries,id',
        'suggestion' => 'required|string|max:300',
        'supporting_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // 5 MB
    ]);

    $filePath = null;
    if ($request->hasFile('supporting_file')) {
        $file = $request->file('supporting_file');
        $fileName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $filePath = $file->storeAs('public/policy_suggestions', $fileName);
    }

    \DB::table('policy_sop_suggestions')->insert([
        'document_id' => $request->document_id,
        'user_id' => Auth::guard('employee')->id(),
        'suggestion' => $request->suggestion,
        'file_path' => $filePath,
        'created_at' => now(),
    ]);

    return back()->with('success', 'Your suggestion has been submitted successfully!');
}



public function policy_suggestions()
{
    // Get the authenticated user from either the 'web' or 'employee' guard
    $user = Auth::user() ?? Auth::guard('employee')->user();

    $query = DB::table('policy_sop_suggestions')
        ->join('employees', 'employees.id', '=', 'policy_sop_suggestions.user_id')
        ->join('policy_sop_libraries', 'policy_sop_libraries.id', '=', 'policy_sop_suggestions.document_id')
        ->select(
            'policy_sop_suggestions.*',
            'employees.first_name as employee_name',
            'policy_sop_libraries.document_title as document_title'
        )
        ->orderBy('policy_sop_suggestions.id', 'desc');

    // Filter suggestions based on user type and designation
    if ($user) {
        // If the user is a superadmin, show all suggestions
        if (isset($user->role) && $user->role === 'superadmin') {
            // No filtering needed
        } 
        // If the user is an employee and their designation is not 2, filter by their user ID
        elseif (isset($user->designation) && $user->designation != 2) {
            $query->where('policy_sop_suggestions.user_id', $user->id);
        }
    }

    $suggestions = $query->get();

    return view('admin.policy.policy_suggestions', compact('suggestions'));
}


}