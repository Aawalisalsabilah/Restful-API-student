<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    // 1. GET ALL STUDENTS
    public function index() {
        $students = Student::all();
        return response()->json([
            'success' => true,
            'message' => 'List Data Mahasiswa',
            'data'    => $students
        ], 200);
    }

    // 2. CREATE STUDENT (Dengan Validasi Pintar)
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'nim'     => 'required|unique:students',
            'nama'    => 'required',
            'jurusan' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal nambahin data, ada yang kurang/salah!',
                'errors'  => $validator->errors()
            ], 422);
        }

        $student = Student::create($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Mahasiswa Berhasil Ditambah!',
            'data'    => $student
        ], 201);
    }

    // 3. SHOW STUDENT BY ID
    public function show($id) {
        $student = Student::find($id);
        if ($student) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Mahasiswa',
                'data'    => $student
            ], 200);
        }
        return response()->json([
            'success' => false,
            'message' => 'Mahasiswa Gak Ada!'
        ], 404);
    }

    // 4. UPDATE STUDENT (Dengan Validasi)
    public function update(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'nim'     => 'required',
            'nama'    => 'required',
            'jurusan' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update data!',
                'errors'  => $validator->errors()
            ], 422);
        }

        $student = Student::find($id);
        if ($student) {
            $student->update($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Berhasil Diupdate!',
                'data'    => $student
            ], 200);
        }
        return response()->json([
            'success' => false,
            'message' => 'Gagal Update, ID Gak Ketemu!'
        ], 404);
    }

    // 5. DELETE STUDENT
    public function destroy($id) {
        $student = Student::find($id);
        if ($student) {
            $student->delete();
            return response()->json([
                'success' => true,
                'message' => 'Data Mahasiswa Berhasil Dihapus!'
            ], 200);
        }
        return response()->json([
            'success' => false,
            'message' => 'Gagal Hapus, ID Gak Ketemu!'
        ], 404);
    }
}
