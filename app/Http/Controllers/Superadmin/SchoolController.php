<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\School;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schools=School::all();
        // dd($schools);
        return Inertia::render('Supperadmin/School/index',[
            'schools'=>$schools
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
                return Inertia::render('Supperadmin/School/create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $validatedData = $request->validate([
              
                'school_name' => 'required|string|max:255',
                // 'email' => 'required|email|unique:schools,email',
                'address' => 'nullable|string|max:255',
                'school_phone' => 'nullable|string|max:20',
                'admin_name' => 'required|string|max:255',
                'admin_email' => 'required|email|unique:users,email',
                'admin_password' => 'required|string|min:8|confirmed',
                'user_name' => 'required|string|max:255|unique:users,username',
                'admin_phone' => 'nullable|string|max:20',
                // Add other validation rules as needed
            ]);

        // dd('welcom');
        // dd($request->all());
        try {
            DB::beginTransaction();
            // Create the school
            $school = School::create([
                'name' => $validatedData['school_name'],
                'email' => $validatedData['admin_email'], // Assuming the school's email is the same as the admin's email
                'phone' => $validatedData['school_phone'],
                'address' => $validatedData['address'],
                'password' => $validatedData['admin_password'], // You might want to hash this password
                // Add other school fields as needed
            ]);
            User::create([
                'name' => $validatedData['admin_name'],
                'email' => $validatedData['admin_email'],
                'password' => $validatedData['admin_password'],
                'username' => $validatedData['user_name'],
                'phone' => $validatedData['admin_phone'],
                'school_id' => $school->id,
                'role' => 'admin',
            ]);
            DB::commit();

            return redirect()->route('schools.index')->with('success', 'School created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred while creating the school: ' . $e->getMessage());
        }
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
         $school=School::where('id',$id)->get(['id','name','email','phone','addres','status'])->first();
        return Inertia::render('Supperadmin/School/edit',[
            'school'=>$school
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:schools,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'addres' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $school = School::findOrFail($id);
        $school->update($validatedData);

        return redirect()->route('schools.index')->with('success', 'School updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $school = School::findOrFail($id);
        $school->delete();

        return redirect()->route('schools.index')->with('success', 'School deleted successfully.');
    }
}
