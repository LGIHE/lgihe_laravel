<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GalleryResource;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->get('per_page', 12), 1), 50);

        $galleries = Gallery::published()->ordered()->paginate($perPage);

        return response()->json([
            'data' => GalleryResource::collection($galleries->getCollection())->resolve(),
            'current_page' => $galleries->currentPage(),
            'last_page' => $galleries->lastPage(),
            'per_page' => $galleries->perPage(),
            'total' => $galleries->total(),
        ]);
    }

    public function show(string $slug)
    {
        $gallery = Gallery::published()->where('slug', $slug)->first();

        if (! $gallery) {
            return response()->json(['message' => 'Gallery not found.'], 404);
        }

        return (new GalleryResource($gallery))->withImages();
    }
}
