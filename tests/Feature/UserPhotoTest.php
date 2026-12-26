<?php

namespace Tests\Feature;

use App\Actions\Users\SaveUserPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_photo_requires_login_and_can_be_read_by_owner_or_admin(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['photo' => 'owner.jpg']);
        Storage::disk('local')->put('user/owner.jpg', 'photo contents');
        $url = route('users.photo', ['photo' => $owner->photo]);

        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($owner)->get($url)->assertOk()->assertStreamedContent('photo contents');
        $this->actingAs(User::factory()->create(['role' => 'operator']))->get($url)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get($url)
            ->assertOk()->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_missing_unreferenced_and_invalid_photo_paths_are_not_served(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['photo' => 'missing.jpg']);
        Storage::disk('local')->put('user/orphan.jpg', 'orphan');
        $this->actingAs($owner);

        $this->get(route('users.photo', ['photo' => 'missing.jpg']))->assertNotFound();
        $this->get(route('users.photo', ['photo' => 'orphan.jpg']))->assertNotFound();
        $this->get('/user-photos/.env')->assertNotFound();
        $this->get('/user-photos/..%2F.env')->assertNotFound();
    }

    public function test_replacement_removes_current_photo_even_with_stale_user_data(): void
    {
        $disk = Storage::fake('local');
        $user = User::factory()->create(['photo' => 'original.jpg']);
        $staleUser = $user->fresh();
        $disk->put('user/original.jpg', 'original photo');
        $saveUserPhoto = app(SaveUserPhoto::class);

        $intermediatePhoto = $saveUserPhoto->execute($user, UploadedFile::fake()->image('first.jpg'));
        $latestPhoto = $saveUserPhoto->execute($staleUser, UploadedFile::fake()->image('second.jpg'));

        $disk->assertMissing(['user/original.jpg', 'user/'.$intermediatePhoto]);
        $disk->assertExists('user/'.$latestPhoto);
        $this->assertSame($latestPhoto, $user->fresh()->photo);
    }

    public function test_replacement_keeps_a_photo_still_used_by_a_soft_deleted_user(): void
    {
        $disk = Storage::fake('local');
        $user = User::factory()->create(['photo' => 'shared.jpg']);
        User::factory()->create(['photo' => 'shared.jpg'])->delete();
        $disk->put('user/shared.jpg', 'shared photo');

        $newPhoto = app(SaveUserPhoto::class)->execute($user, UploadedFile::fake()->image('replacement.jpg'));

        $disk->assertExists(['user/shared.jpg', 'user/'.$newPhoto]);
        $this->assertSame($newPhoto, $user->fresh()->photo);
    }
}
