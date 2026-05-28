<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentInfo;

class StudentInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = StudentInfo::all();
        return view('students.form', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'birthday' => 'required',
            'email' => 'required|email',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageName = time() . '.' . $request->image->extension();
        $imagePath = public_path('images');
        if (! is_dir($imagePath)) {
            mkdir($imagePath, 0755, true);
        }
        $request->image->move($imagePath, $imageName);

        StudentInfo::create([
            'name' => $request->name,
            'birthday' => $request->birthday,
            'email' => $request->email,
            'image' => $imageName,
        ]);

        return redirect()->back()->with('success', 'Student information saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StudentInfo $studentInfo)
    {
        return view('students.show', compact('studentInfo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentInfo $studentInfo)
    {
        return view('students.edit', compact('studentInfo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudentInfo $studentInfo)
    {
        $request->validate([
            'name' => 'required',
            'birthday' => 'required',
            'email' => 'required|email',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'birthday', 'email']);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $imagePath = public_path('images');
            if (! is_dir($imagePath)) {
                mkdir($imagePath, 0755, true);
            }
            $request->image->move($imagePath, $imageName);
            $data['image'] = $imageName;
        }

        $studentInfo->update($data);

        return redirect()->back()->with('success', 'Student information updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentInfo $studentInfo)
    {
        if ($studentInfo->image && file_exists(public_path('images/' . $studentInfo->image))) {
            @unlink(public_path('images/' . $studentInfo->image));
        }

        $studentInfo->delete();

        return redirect()->back()->with('success', 'Student information deleted successfully.');
    }
}
