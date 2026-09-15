<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::orderBy('id', 'desc')->get();

        return view('asset.index', compact('assets'));
    }

    public function create()
    {
        return view('asset.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:5|max:100',
            'image' => 'required|mimes:jpg,jpeg,png,gif',
            'video_path' => 'required|mimes:mp4,mov,avi,wmv|max:51200',
        ]);

        $asset = new Asset();
        $asset->title = $request->input('title');

        $image = $request->file('image');

        if ($image) {
            $image_path = time() . '_' . $image->getClientOriginalName();
            Storage::disk('images')->put($image_path, File::get($image));
            $asset->image = $image_path;
        }

        $video_file = $request->file('video_path');

        if ($video_file) {
            $video_path = time() . '_' . $video_file->getClientOriginalName();
            Storage::disk('videos')->put($video_path, File::get($video_file));
            $asset->video_path = $video_path;
        }

        $asset->save();

        return redirect()
            ->route('asset.index')
            ->with('success', 'El archivo se ha subido correctamente.');
    }

    public function show(string $id)
    {
        $asset = Asset::findOrFail($id);

        return view('asset.show', compact('asset'));
    }

    public function getImage($filename)
    {
        $file = Storage::disk('images')->get($filename);

        return new Response($file, 200);
    }

    public function getVideo($filename)
    {
        $file = Storage::disk('videos')->get($filename);

        return new Response($file, 200);
    }
}