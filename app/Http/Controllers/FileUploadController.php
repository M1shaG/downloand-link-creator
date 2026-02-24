<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FileUploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $file = $request->file('file');

        $filename = Str::uuid() . '.' .
                    $file->getClientOriginalExtension();

        Storage::disk('public')->putFileAs(
            'uploads',
            $file,
            $filename
        );

    $url = URL::temporarySignedRoute(
        'file.download',
        now()->addDays(7),
        ['filename' => $filename]
    );

        return view('show', compact('url'));
    }

    public function download(string $filename)
    {
        $path = "uploads/$filename";

        abort_unless(
            Storage::disk('public')->exists($path),
            404
        );

        return Storage::disk('public')
            ->download($path);
    }
}