<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Menampilkan semua mahasiswa
    public function index()
    {
        $students = Student::latest()->get();

        return view('students.index', compact('students'));
    }

    // Menampilkan form tambah mahasiswa
    public function create()
    {
        return view('students.create');
    }

    // Menyimpan mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:students,nim',
            'nama' => 'required',
            'email' => 'required|email|unique:students,email',
            'jurusan' => 'required',
            'alamat' => 'nullable',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

// Menampilkan form edit
public function edit(Student $student)
{
    return view('students.edit', compact('student'));
}

// Memperbarui data mahasiswa
public function update(Request $request, Student $student)
{
    $request->validate([
        'nim' => 'required|unique:students,nim,' . $student->id,
        'nama' => 'required',
        'email' => 'required|email|unique:students,email,' . $student->id,
        'jurusan' => 'required',
        'alamat' => 'nullable',
    ]);

    $student->update($request->all());

    return redirect()->route('students.index')
        ->with('success', 'Data mahasiswa berhasil diperbarui.');
}
public function destroy(Student $student)
{
    $student->delete();

    return redirect()->route('students.index')
        ->with('success', 'Data mahasiswa berhasil dihapus.');
}
}


