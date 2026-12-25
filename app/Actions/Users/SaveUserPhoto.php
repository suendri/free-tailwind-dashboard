<?php

namespace App\Actions\Users;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use RuntimeException;
use Throwable;

class SaveUserPhoto
{
    public function execute(User $user, UploadedFile $photo): string
    {
        $disk = Storage::disk('local');
        $fileName = Str::uuid().'.jpg';
        $targetPath = 'user/'.$fileName;
        $previousPhoto = $user->photo;

        $manager = new ImageManager(new GdDriver);
        $image = $manager
            ->decodePath($photo->getRealPath())
            ->cover(320, 320)
            ->encode(new JpegEncoder(quality: 85));

        if (! $disk->put($targetPath, (string) $image)) {
            throw new RuntimeException('Could not store user photo.');
        }

        try {
            $user->update(['photo' => $fileName]);
        } catch (Throwable $exception) {
            $disk->delete($targetPath);

            throw $exception;
        }

        if ($previousPhoto !== null) {
            $disk->delete('user/'.basename($previousPhoto));
        }

        return $fileName;
    }
}
