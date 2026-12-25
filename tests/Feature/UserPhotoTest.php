<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
