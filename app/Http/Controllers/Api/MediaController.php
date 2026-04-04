<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;

class MediaController extends Controller
{
    public function index()
    {
        return Media::latest()->get();
    }

    public function store(Request $request)
    {
        $media = Media::create([
            'url' => $request->url,
            'public_id' => $request->public_id,
            'name' => $request->name,
        ]);

        return response()->json($media, 201);
    }
}
