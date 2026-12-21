<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200)
            ->assertSee('Medhaversum Gurukulam')
            ->assertSee('Blindfold Activities')
            ->assertSee('Excessive Screen Time')
            ->assertSee('wa.me/919893362477')
            ->assertSee('ai-chat-toggle');
        $this->get('/programs')->assertStatus(200)->assertSee('Midbrain Activation')->assertSee('DMIT');
        $this->get('/classes')->assertStatus(200)
            ->assertSee('Online &amp; Offline Classes', false)
            ->assertSee('Sunday Mega Class')
            ->assertSee('Geeta Updesh')
            ->assertSee('Sudarshan Kriya')
            ->assertSee('Seven Chakra Activation')
            ->assertSee('Galaxy Travelling / Yoga Nidra');
        $this->get('/plans')->assertStatus(200)->assertSee('3 Months Course')->assertSee('15,000')->assertSee('DMIT');
        $this->get('/about')->assertStatus(200)->assertSee('Dr. Mahesh Sahu (PT)');
        $this->get('/faqs')->assertStatus(200)->assertSee('Frequently Asked Questions');
        $this->get('/contact')->assertStatus(200)->assertSee('Book a Free Child Assessment');
        $this->get('/policies')->assertStatus(200)->assertSee('Privacy Policy');
        $this->get('/protocols')->assertStatus(200)
            ->assertSee('Medhaversum Gurukulam Protocols')
            ->assertSee('100% Attendance')
            ->assertSee('Non-Refundable')
            ->assertSee('no junk food')
            ->assertSee('lower &amp; T-shirt', false);
        $this->get('/gallery')->assertStatus(200)
            ->assertSee('Photo Gallery')
            ->assertDontSee('Upload New Gallery Photo');
        $this->get('/blogs')->assertStatus(200)
            ->assertSee('Gurukulam Blogs')
            ->assertDontSee('Publish New Blog Article');
        $this->get('/blogs/reduce-screen-time-mobile-addiction-naturally')->assertStatus(200)
            ->assertSee('How to Reduce Screen Time');
    }

    public function test_ai_chat_responds_to_website_queries(): void
    {
        $this->postJson('/chat', ['message' => 'What are your plans and fees?'])
            ->assertStatus(200)
            ->assertJsonStructure(['reply', 'suggestions'])
            ->assertSee('15,000')
            ->assertSee('70,000');

        $this->postJson('/chat', ['message' => 'Tell me about DMIT'])
            ->assertStatus(200)
            ->assertSee('Thumb Prints')
            ->assertSee('6,000');

        $this->postJson('/chat', ['message' => 'contact number and timings'])
            ->assertStatus(200)
            ->assertSee('+91 98933 62477');

        $this->postJson('/chat', ['message' => 'tell me about policy and terms'])
            ->assertStatus(200)
            ->assertSee('Privacy Policy');

        $this->postJson('/chat', ['message' => 'how do you work and who is Dr Mahesh Sahu?'])
            ->assertStatus(200)
            ->assertSee('Baseline Observation');

        $this->postJson('/chat', ['message' => 'What are the student protocols, dress code and food policy?'])
            ->assertStatus(200)
            ->assertSee('Non-Refundable')
            ->assertSee('no junk food');

        $this->postJson('/chat', ['message' => 'Tell me about Sunday schedule and blindfold reading'])
            ->assertStatus(200)
            ->assertSee('Geeta Updesh')
            ->assertSee('Newspaper Reading');
    }

    public function test_assessment_request_can_be_submitted(): void
    {
        $response = $this->post('/assessments', [
            'parent_name' => 'Anjali Verma',
            'child_age' => 8,
            'phone' => '+91 98933 62477',
            'program' => 'Midbrain Activation & Focus (Ages 5–14)',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('assessment_success');

        $this->assertDatabaseHas('assessment_requests', [
            'parent_name' => 'Anjali Verma',
            'child_age' => 8,
            'phone' => '+91 98933 62477',
        ]);
    }

    public function test_admin_panel_requires_auth_and_manages_enquiries_blogs_and_gallery(): void
    {
        // Unauthenticated visitors are redirected to login
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->post('/admin/blogs', ['title' => 'Blocked'])->assertRedirect(route('admin.login'));
        $this->post('/admin/gallery', ['title' => 'Blocked'])->assertRedirect(route('admin.login'));

        // Log in as admin
        $this->post('/admin/login', [
            'email' => 'admin@medhaversum.in',
            'password' => 'Medhaversum@2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertStatus(200)
            ->assertSee('Gurukulam Admin Dashboard')
            ->assertSee('Analytics &amp; Overview', false)
            ->assertSee('Contact &amp; Assessment Enquiries', false);

        // Publish blog from admin and verify it appears on public /blogs & /
        $this->post('/admin/blogs', [
            'title' => 'Building Calm Focus Before Exams',
            'category' => 'Parenting & Focus',
            'author' => 'Dr. Mahesh Sahu (PT)',
            'excerpt' => 'Simple 10-minute breathing and Trataka habits for exam readiness.',
            'content' => "First paragraph about calm focus.\n\nSecond paragraph about Trataka.",
        ])->assertRedirect(route('admin.dashboard') . '#blogs');

        $this->get('/blogs')->assertStatus(200)->assertSee('Building Calm Focus Before Exams');
        $this->get('/')->assertStatus(200)->assertSee('Building Calm Focus Before Exams');
        $this->get('/blogs/building-calm-focus-before-exams')->assertStatus(200)->assertSee('First paragraph about calm focus.');

        $post = \App\Models\BlogPost::firstOrFail();
        $this->delete('/admin/blogs/' . $post->id)->assertRedirect(route('admin.dashboard') . '#blogs');
        $this->assertDatabaseCount('blog_posts', 0);

        // Upload gallery photo from admin and verify it appears on public /gallery & /
        $file = UploadedFile::fake()->image('sunday-mega-class.jpg', 800, 600);
        $this->post('/admin/gallery', [
            'title' => 'Sunday Blindfold Demo',
            'category' => 'Blindfold Activities',
            'caption' => 'Students reading books blindfolded.',
            'photo' => $file,
        ])->assertRedirect(route('admin.dashboard') . '#gallery');

        $this->get('/gallery')->assertStatus(200)->assertSee('Sunday Blindfold Demo');
        $this->get('/')->assertStatus(200)->assertSee('Sunday Blindfold Demo');

        $photo = \App\Models\GalleryPhoto::firstOrFail();
        $this->delete('/admin/gallery/' . $photo->id)->assertRedirect(route('admin.dashboard') . '#gallery');
        $this->assertDatabaseCount('gallery_photos', 0);

        if (File::isDirectory(public_path('uploads/gallery')) && count(File::files(public_path('uploads/gallery'))) === 0) {
            File::deleteDirectory(public_path('uploads/gallery'));
        }
    }
}
