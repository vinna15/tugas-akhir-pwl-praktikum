<?php

namespace App\Http\Controllers;

use App\Exports\StudentsExport;
use App\Imports\StudentsImport;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['students'] = User::role('mahasiswa')->get();
        return view('users.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'npm' => 'required|numeric|unique:users,npm',
            'username' => 'required|max:255',
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        $user = User::create([
            'npm' => $validated['npm'],
            'username' => $validated['username'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole('mahasiswa');

        $notif = array(
            'message' => 'Data Berhasil Ditambahkan',
            'alert-type' => 'success'
        );

        return redirect()->route('students.index')->with($notif);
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
        $data['student'] = User::findOrFail($id);

        return view('users.update', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'username' => 'required|max:255',
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|email',
        ]);

        $student = User::findOrFail($id);

        $student->update($validated);

        if ($request->filled('password')) {
            $student->update([
                'password' => Hash::make($request->password),
            ]);
        }

        $notif = array(
            'message' => 'Data Berhasil DiUpdate',
            'alert-type' => 'success'
        );

        return redirect()->route('students.index')->with($notif);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = User::findOrFail($id);
        $student->delete();

        $notif = array(
            'message' => 'Data berhasil di hapus',
            'alert-type' => 'success'
        );
        return redirect()->route('students.index')->with($notif);
    }

    public function print()
    {
        $students = User::role('mahasiswa')->get();

        $pdf = Pdf::loadView('users.print', [
            'students' => $students
        ]);

        return $pdf->stream('data_mahasiswa.pdf');
    }
    public function export()
    {
        return Excel::download(new StudentsExport, 'data_mahasiswa.xlsx');
    }

    public function import(Request $req)
    {
        $req->validate([
            'file' => 'required|max:10000|mimes:xlsx,xls',
        ]);

        Excel::import(new StudentsImport, $req->file('file'));

        $notif = [
            'message' => 'Import Data Mahasiswa Berhasil',
            'alert-type' => 'success'
        ];

        return redirect()->route('students.index')->with($notif);
    }
}
