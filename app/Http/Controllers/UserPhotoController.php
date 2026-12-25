<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserPhotoController extends Controller
{
    public function __invoke(Request $request, string $photo): StreamedResponse
    {
        $owner = User::query()->where('photo', $photo)->firstOrFail();

        abort_unless($request->user()->is($owner) || $request->user()->role === 'admin', 403);
        abort_unless(Storage::disk('local')->exists('user/'.$photo), 404);

        return Storage::disk('local')->response('user/'.$photo, headers: [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
