<?php

namespace App\Http\Controllers;

use App\Models\GalleryPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public const CATEGORIES = [
        'Sunday Mega Class',
        'Blindfold Activities',
        'Yoga & Meditation',
        'Summer Camp & Events',
    ];

    public function home(): View
    {
        $uploaded = Schema::hasTable('gallery_photos')
            ? GalleryPhoto::latest()->take(6)->get()
            : collect();

        $galleryPhotos = $uploaded->isNotEmpty()
            ? $uploaded->map(fn (GalleryPhoto $p) => [
                'id' => $p->id,
                'title' => $p->title,
                'category' => $p->category,
                'caption' => $p->caption,
                'url' => asset($p->image_path),
                'uploaded' => true,
            ])->all()
            : $this->defaultShowcase();

        $blogPosts = BlogController::homePosts();

        return view('home', compact('galleryPhotos', 'blogPosts'));
    }

    public function index(): View
    {
        $uploaded = Schema::hasTable('gallery_photos')
            ? GalleryPhoto::latest()->get()->map(fn (GalleryPhoto $p) => [
                'id' => $p->id,
                'title' => $p->title,
                'category' => $p->category,
                'caption' => $p->caption,
                'url' => asset($p->image_path),
                'uploaded' => true,
            ])->all()
            : [];

        $photos = !empty($uploaded) ? $uploaded : $this->defaultShowcase();
        $categories = self::CATEGORIES;

        return view('gallery', compact('photos', 'categories'));
    }

    public function store(Request $request): RedirectResponse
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
            ->route('gallery')
            ->with('gallery_success', 'Photo added to the Gurukulam Gallery.');
    }

    public function destroy(GalleryPhoto $photo): RedirectResponse
    {
        if (str_starts_with($photo->image_path, 'uploads/gallery/')) {
            $fullPath = public_path($photo->image_path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $photo->delete();

        return redirect()
            ->route('gallery')
            ->with('gallery_success', 'Photo removed from the gallery.');
    }

    private function defaultShowcase(): array
    {
        return [
            [
                'id' => null,
                'title' => 'Guided Mindful Concentration',
                'category' => 'Sunday Mega Class',
                'caption' => 'Calm, screen-free classroom training building attention span and sitting tolerance.',
                'url' => asset('images/hero-training.png'),
                'uploaded' => false,
            ],
            [
                'id' => null,
                'title' => 'Blindfold & Midbrain Activities',
                'category' => 'Blindfold Activities',
                'caption' => 'Students demonstrating blindfold card, colour, book, and newspaper reading.',
                'url' => asset('images/video-midbrain.png'),
                'uploaded' => false,
            ],
            [
                'id' => null,
                'title' => 'Parent & Child Progress Moments',
                'category' => 'Yoga & Meditation',
                'caption' => 'Holistic confidence, stage-fear removal, and joyful learning at Khatiwala Tank, Indore.',
                'url' => asset('images/video-parent-story.png'),
                'uploaded' => false,
            ],
            [
                'id' => null,
                'title' => 'Clinical Guidance with Dr. Mahesh Sahu (PT)',
                'category' => 'Summer Camp & Events',
                'caption' => '20+ years of pediatric neuro-sensory and cognitive mentorship.',
                'url' => asset('images/dr-mahesh-sahu.png'),
                'uploaded' => false,
            ],
        ];
    }
}
