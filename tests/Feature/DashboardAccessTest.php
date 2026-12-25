<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_open_dashboard(): void
    {
        $user = User::factory()->create();
        Category::factory()->count(2)->create();
        Post::factory()->count(3)->create(['created_at' => now()]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Categories')
            ->assertSee('Posts')
            ->assertSee('Users')
            ->assertSee('Posts '.now()->year)
            ->assertSee('posts-year-chart')
            ->assertSee('data-posts-year-chart')
            ->assertDontSee('cdn.jsdelivr.net/npm/apexcharts');
    }

    public function test_unverified_user_is_redirected_to_email_verification_notice(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('verification.notice'));
    }

    public function test_sidebar_avatar_owns_its_photo_state_and_update_listener(): void
    {
        $user = User::factory()->create(['photo' => 'sidebar-photo.jpg']);
        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();

        $document = new \DOMDocument;
        $previousErrorSetting = libxml_use_internal_errors(true);

        try {
            $document->loadHTML($response->getContent());
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorSetting);
        }

        $xpath = new \DOMXPath($document);
        $avatar = $xpath->query('//*[@data-sidebar-avatar]')->item(0);

        $this->assertInstanceOf(\DOMElement::class, $avatar);
        $this->assertStringContainsString('sidebar-photo.jpg', $avatar->getAttribute('x-data'));
        $this->assertStringContainsString('photoUrl', $avatar->getAttribute('x-data'));
        $this->assertStringContainsString('photoUrl = $event.detail.url', $avatar->getAttribute('x-on:user-photo-updated.window'));
        $this->assertSame(1, $xpath->query('.//img[@*[name()=":src"]="photoUrl"]', $avatar)->length);
    }
}
