<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    // ✅ GET ALL
    public function index()
    {
        return response()->json(
            Gallery::latest()->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'slug' => $item->slug,
                    'description' => $item->description,
                    'image' => asset('storage/' . $item->image),
                ];
            })
        );
    }

    // ✅ GET SINGLE
    public function show($slug)
    {
        $item = Gallery::where('slug', $slug)->first();

        if (!$item) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json([
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'description' => $item->description,
            'image' => asset('storage/' . $item->image),
        ]);
    }

    // ✅ STORE
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('gallery', 'public');

        $gallery = Gallery::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'image' => $imagePath, // ✅ store path only
        ]);

        return response()->json($gallery);
    }

    // ✅ DELETE
    public function destroy($id)
    {
        $gallery = Gallery::find($id);

        if (!$gallery) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $gallery->delete();

        return response()->json(['message' => 'Deleted']);
    }
}