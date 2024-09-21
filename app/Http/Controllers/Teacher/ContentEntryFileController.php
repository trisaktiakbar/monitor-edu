<?php

namespace App\Http\Controllers\Teacher;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ContentEntryFileController extends Controller
{
    public function store(Request $req)
    {
        $file = $req->file('file');
        $file_display_name = $file->getClientOriginalName();
        $filename = uniqid() . "." . $file->extension(); // Menghasilkan nama file unik

        // Menyimpan file sementara ke direktori "storage/temp"
        $path = $file->storeAs('public/temp/course/content-entry', $filename); // Simpan file di storage 'temp'

        return response()->json([
            'filename' => $filename,
            'file_display_name' => $file_display_name
        ]);
    }

    public function destroy(Request $request)
    {
        $filename = $request->input('filename');
        $filePath = 'public/temp/course/content-entry/' . $filename;

        if (Storage::exists($filePath)) {
            Storage::delete($filePath);
            return response()->json(['message' => 'File dihapus: ' . $filename], 200);
        } else {
            return response()->json(['message' => 'File tidak ditemukan'], 404);
        }
    }
}
