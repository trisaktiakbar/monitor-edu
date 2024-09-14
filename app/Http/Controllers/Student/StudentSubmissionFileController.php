<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class StudentSubmissionFileController extends Controller
{
    public function store(Request $req)
    {
        $file = $req->file('file');
        $file_display_name = $file->getClientOriginalName();
        $filename = uniqid() . "." . $file->extension(); // Menghasilkan nama file unik

        $path = $file->storeAs('public/temp/course/student-submission', $filename); // Simpan file di storage 'temp'

        return response()->json([
            'filename' => $filename,
            'file_display_name' => $file_display_name
        ]);
    }

    public function destroy(Request $request)
    {
        $filename = $request->input('filename');
        $filePath = 'public/temp/course/student-submission/' . $filename;

        if (Storage::exists($filePath)) {
            Storage::delete($filePath);
            return response()->json(['message' => 'File dihapus: ' . $filename], 200);
        } else {
            return response()->json(['message' => 'File tidak ditemukan'], 404);
        }
    }
}
