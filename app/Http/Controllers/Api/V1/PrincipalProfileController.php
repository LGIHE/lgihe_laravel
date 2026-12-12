<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PrincipalProfile;
use Illuminate\Support\Facades\Storage;

class PrincipalProfileController extends Controller
{
    public function show()
    {
        $profile = PrincipalProfile::first();

        if (! $profile) {
            return response()->json([
                'message' => 'Principal profile not found.',
            ], 404);
        }

        return response()->json([
            'data' => [
                'id'         => $profile->id,
                'name'       => $profile->name,
                'title'      => $profile->title,
                'photo_url'  => $profile->photo
                    ? Storage::disk('public')->url($profile->photo)
                    : null,
                'bio'        => $profile->bio,
                'message'    => $profile->message,
                'updated_at' => $profile->updated_at,
            ],
        ]);
    }
}
