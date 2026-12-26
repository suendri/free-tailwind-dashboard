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
        $connection = $user->getConnection();

        $manager = new ImageManager(new GdDriver);
        $image = $manager
            ->decodePath($photo->getRealPath())
            ->cover(320, 320)
            ->encode(new JpegEncoder(quality: 85));

        if (! $disk->put($targetPath, (string) $image)) {
            throw new RuntimeException('Could not store user photo.');
        }

        try {
            $previousPhoto = $connection->transaction(function () use ($user, $fileName): ?string {
                $currentUser = $user->newQuery()->lockForUpdate()->findOrFail($user->getKey());
                $previousPhoto = $currentUser->photo;

                if (! $currentUser->update(['photo' => $fileName])) {
                    throw new RuntimeException('Could not update user photo reference.');
                }

                return $previousPhoto;
            });
        } catch (Throwable $exception) {
            $disk->delete($targetPath);

            throw $exception;
        }

        $user->photo = $fileName;
        $user->syncOriginalAttribute('photo');

        if (filled($previousPhoto)) {
            $connection->afterCommit(function () use ($disk, $user, $previousPhoto): void {
                $previousFileName = basename($previousPhoto);

                if ($user->newQuery()->withTrashed()->whereIn('photo', [$previousPhoto, $previousFileName])->exists()) {
                    return;
                }

                $path = 'user/'.$previousFileName;

                if (! $disk->delete($path)) {
                    report(new RuntimeException("Could not delete previous user photo at {$path}."));
                }
            });
        }

        return $fileName;
    }
}
