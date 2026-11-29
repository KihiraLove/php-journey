<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ImageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpeg,jpg,png,gif,avif,webp',
                'max:2048'
            ]
        ]);

        $files = $request->file('images');
        DB::transaction(function () use ($files) {
            foreach ($files as $file) {
                $stream = fopen($file->getRealPath(), 'rb');

                abort_if($stream === false, 500, 'Could not read uploaded image.');

                try {
                    $image = new Image();
                    $image->original_name = $file->getClientOriginalName();
                    $image->mime_type = $file->getMimeType();
                    $image->size = $file->getSize();
                    $image->data = $stream;
                    $image->save();
                } finally {
                    fclose($stream);
                }
            }
        });

        return redirect('/upload')
            ->with('status', 'Upload completed successfully.');
    }

    public function index(): View
    {
        $images = Image::query()
        ->latest('id')
        ->get(['id', 'original_name']);

        return view('gallery', [
            'images' => $images
        ]);
    }

    public function show(Image $image): Response
    {
        return response($image->data)
            ->header('Content-Type', $image->mime_type)
            ->header('X-Content-Type-Options', 'nosniff');
    }
}
