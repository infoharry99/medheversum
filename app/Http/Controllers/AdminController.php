<?php

namespace App\Http\Controllers;

use App\Models\AssessmentRequest;
use App\Models\BlogPost;
use App\Models\GalleryPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('is_admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $expectedEmail = (string) env('ADMIN_EMAIL', 'admin@medhaversum.in');
        $expectedPassword = (string) env('ADMIN_PASSWORD', 'Medhaversum@2026');

        if (
            !hash_equals(strtolower($expectedEmail), strtolower($validated['email'])) ||
            !hash_equals($expectedPassword, $validated['password'])
        ) {
            return back()
                ->withInput(['email' => $validated['email']])
                ->withErrors(['email' => 'Invalid admin email or password.']);
        }

        $request->session()->regenerate();
        $request->session()->put('is_admin', true);
        $request->session()->put('admin_email', $expectedEmail);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['is_admin', 'admin_email']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard(): View
    {
        $enquiries = Schema::hasTable('assessment_requests')
            ? AssessmentRequest::latest()->get()
            : collect();

        $blogs = Schema::hasTable('blog_posts')
            ? BlogPost::latest()->get()
            : collect();

        $photos = Schema::hasTable('gallery_photos')
            ? GalleryPhoto::latest()->get()
            : collect();

        $recentEnquiriesCount = $enquiries->filter(
            fn ($e) => $e->created_at && $e->created_at->gte(now()->subDays(7))
        )->count();

        $programBreakdown = $enquiries
            ->groupBy('program')
            ->map(fn ($items, $program) => [
                'program' => $program ?: 'General Assessment',
                'count' => $items->count(),
            ])
            ->sortByDesc('count')
            ->values();

        $stats = [
            'enquiries_total' => $enquiries->count(),
            'enquiries_week' => $recentEnquiriesCount,
            'blogs_total' => $blogs->count(),
            'photos_total' => $photos->count(),
        ];

        $blogCategories = BlogController::CATEGORIES;
        $galleryCategories = GalleryController::CATEGORIES;

        return view('admin.dashboard', compact(
            'enquiries',
            'blogs',
            'photos',
            'stats',
            'programBreakdown',
            'blogCategories',
            'galleryCategories'
        ));
    }

    public function destroyEnquiry(AssessmentRequest $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()
            ->to(route('admin.dashboard') . '#enquiries')
            ->with('admin_success', 'Enquiry removed.');
    }

    public function storeBlog(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:60'],
            'author' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:320'],
            'content' => ['required', 'string', 'max:10000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $baseSlug = Str::slug($validated['title']) ?: 'blog-post';
        $slug = $baseSlug;
        $counter = 1;
        while (BlogPost::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $directory = public_path('uploads/blogs');
            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $file = $request->file('cover_image');
            $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $filename);
            $imagePath = 'uploads/blogs/' . $filename;
        }

        BlogPost::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'author' => $validated['author'] ?: 'Dr. Mahesh Sahu (PT)',
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->to(route('admin.dashboard') . '#blogs')
            ->with('admin_success', 'Blog article published to live website.');
    }

    public function destroyBlog(BlogPost $post): RedirectResponse
    {
        if ($post->image_path && str_starts_with($post->image_path, 'uploads/blogs/')) {
            $fullPath = public_path($post->image_path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $post->delete();

        return redirect()
            ->to(route('admin.dashboard') . '#blogs')
            ->with('admin_success', 'Blog article deleted.');
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:60'],
            'caption' => ['nullable', 'string', 'max:300'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $directory = public_path('uploads/gallery');
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $file = $request->file('photo');
        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        GalleryPhoto::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'caption' => $validated['caption'] ?? null,
            'image_path' => 'uploads/gallery/' . $filename,
            'is_featured' => true,
        ]);

        return redirect()
            ->to(route('admin.dashboard') . '#gallery')
            ->with('admin_success', 'Photo uploaded to live Gallery.');
    }

    public function destroyGallery(GalleryPhoto $photo): RedirectResponse
    {
        if (str_starts_with($photo->image_path, 'uploads/gallery/')) {
            $fullPath = public_path($photo->image_path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $photo->delete();

        return redirect()
            ->to(route('admin.dashboard') . '#gallery')
            ->with('admin_success', 'Gallery photo removed.');
    }
}
