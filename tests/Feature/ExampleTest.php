<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use App\Models\User;
use App\Models\GuestNotification;
use App\Models\Page;
use App\Models\TeamMember;
use App\Models\Article;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_minimal_inertia_page_is_rendered(): void
    {
        $response = $this->get('/__inertia-test');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) =>
            $page->component('IntegrationTest')
                ->where('message', 'Inertia React integration is active')
                ->has('auth')
        );
    }

    public function test_public_design_foundation_page_is_rendered(): void
    {
        $response = $this->get('/__design-foundation/public');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) =>
            $page->component('DesignFoundation')
                ->where('mode', 'public')
        );
    }

    public function test_admin_design_foundation_page_is_rendered(): void
    {
        $response = $this->get('/__design-foundation/admin');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) =>
            $page->component('DesignFoundation')
                ->where('mode', 'admin')
        );
    }

    public function test_real_homepage_is_rendered_by_inertia(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) =>
            $page->component('Public/Home')
                ->has('galleryImages')
                ->has('articles')
                ->has('teamMembers')
                ->has('seo')
        );
    }

    public function test_real_admin_dashboard_is_rendered_by_inertia(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) =>
            $page->component('Admin/Dashboard')
                ->has('visitorData')
                ->has('articles')
        );
    }

    public function test_homepage_contact_form_is_accepted(): void
    {
        Mail::fake();

        $response = $this->post('/send-email', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'subject' => 'Website inquiry',
            'message' => 'This is a test message.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('guest_notifications', [
            'email' => 'test@example.com',
            'message' => 'You have sent a message: Website inquiry',
        ]);
    }

    public function test_company_and_services_public_pages_are_rendered_by_inertia(): void
    {
        Page::create(['title' => 'Company', 'content' => '<p>Company content</p>']);
        Page::create(['title' => 'Services', 'content' => '<p>Services content</p>']);

        $this->get('/company')
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Public/ContentPage')
                    ->where('kind', 'company')
                    ->has('page')
            );

        $this->get('/services')
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Public/ContentPage')
                    ->where('kind', 'services')
                    ->has('page')
            );
    }

    public function test_team_blog_article_and_contact_public_pages_are_rendered_by_inertia(): void
    {
        $user = User::factory()->create();
        TeamMember::create([
            'name' => 'Test Member',
            'title' => 'Manager',
            'picture' => 'assets/images/test.jpg',
            'order' => 1,
        ]);
        $article = Article::create([
            'title' => 'Test Article',
            'slug' => 'test-article',
            'content' => '<p>Test article content</p>',
            'main_picture' => null,
            'user_id' => $user->id,
        ]);

        $this->get('/team')
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Public/Team')
                    ->has('teamMembers', 1)
            );

        $this->get('/blogs')
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Public/Blogs')
                    ->has('articles', 1)
            );

        $this->get('/articles/blog/test-article')
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Public/ArticleDetail')
                    ->where('article.slug', 'test-article')
            );

        $this->get('/landing')
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Public/Contact')
            );
    }

    public function test_privacy_and_terms_pages_are_rendered_by_inertia(): void
    {
        $this->get('/privacy-policy')
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Public/Policy')
                    ->where('policy', 'privacy')
            );

        $this->get('/terms-and-conditions')
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Public/Policy')
                    ->where('policy', 'terms')
            );
    }
}
