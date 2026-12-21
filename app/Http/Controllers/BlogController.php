<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public const CATEGORIES = [
        'Parenting & Focus',
        'Brain Training',
        'Yoga & Mindfulness',
        'Child Development',
    ];

    public static function homePosts(): array
    {
        $posts = Schema::hasTable('blog_posts')
            ? BlogPost::latest()->take(3)->get()
            : collect();

        if ($posts->isNotEmpty()) {
            return $posts->map(fn (BlogPost $post) => self::formatPost($post))->all();
        }

        return self::defaultPosts();
    }

    public function index(): View
    {
        $dbPosts = Schema::hasTable('blog_posts')
            ? BlogPost::latest()->get()->map(fn (BlogPost $post) => self::formatPost($post))->all()
            : [];

        $posts = !empty($dbPosts) ? $dbPosts : self::defaultPosts();
        $categories = self::CATEGORIES;

        return view('blogs', compact('posts', 'categories'));
    }

    public function show(string $slug): View
    {
        $dbPost = Schema::hasTable('blog_posts')
            ? BlogPost::where('slug', $slug)->first()
            : null;

        if ($dbPost) {
            $post = self::formatPost($dbPost);
            return view('blog-show', compact('post'));
        }

        foreach (self::defaultPosts() as $default) {
            if ($default['slug'] === $slug) {
                $post = $default;
                return view('blog-show', compact('post'));
            }
        }

        abort(404);
    }

    public function store(Request $request): RedirectResponse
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
            ->route('blogs')
            ->with('blog_success', 'Blog article published successfully.');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        if ($post->image_path && str_starts_with($post->image_path, 'uploads/blogs/')) {
            $fullPath = public_path($post->image_path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $post->delete();

        return redirect()
            ->route('blogs')
            ->with('blog_success', 'Blog article removed.');
    }

    private static function formatPost(BlogPost $post): array
    {
        return [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'category' => $post->category,
            'author' => $post->author,
            'excerpt' => $post->excerpt,
            'content' => $post->content,
            'image_url' => $post->image_path ? asset($post->image_path) : asset('images/hero-training.png'),
            'date' => $post->created_at?->format('d M Y') ?? date('d M Y'),
            'uploaded' => true,
        ];
    }

    private static function defaultPosts(): array
    {
        return [
            [
                'id' => null,
                'title' => 'How to Reduce Screen Time & Mobile Addiction in Children Naturally',
                'slug' => 'reduce-screen-time-mobile-addiction-naturally',
                'category' => 'Parenting & Focus',
                'author' => 'Dr. Mahesh Sahu (PT)',
                'excerpt' => 'Practical, screen-free Gurukulam routines that replace phone dependency with fun brain games, sitting tolerance, and joyful focus.',
                'content' => "Excessive screen time and mobile addiction directly affect a child's attention span, sleep quality, and emotional patience. When children get used to fast-paced mobile stimulation, sitting still for schoolwork feels boring and frustrating.\n\nAt Medhaversum Gurukulam, we replace passive screen habits with 'Fun With Learning' — engaging sensory puzzles, memory games, Pranayama, and group challenges. Within 4 to 6 weeks of structured offline Sunday Mega Classes and guided weekday practice, parents notice calmer moods, better listening, and improved homework sitting tolerance.\n\nStart at home with three simple steps: keep a fixed 30-minute screen-free family hour after school, introduce 5 minutes of deep breathing before study, and encourage hands-on activities like chess, storytelling, or art & craft.",
                'image_url' => asset('images/hero-training.png'),
                'date' => '21 Dec 2026',
                'uploaded' => false,
            ],
            [
                'id' => null,
                'title' => 'Blindfold Activities Explained: Building Deep Concentration & Confidence',
                'slug' => 'blindfold-activities-concentration-confidence',
                'category' => 'Brain Training',
                'author' => 'Dr. Mahesh Sahu (PT)',
                'excerpt' => 'Discover how blindfold card reading, colour recognition, and book reading train sensory focus, intuition, and stage confidence.',
                'content' => "One of the signature highlights at Medhaversum Gurukulam is our Blindfold Activity training — where students demonstrate Card Reading, Colour Reading, Book Reading, and Newspaper Reading while blindfolded.\n\nFar from being a trick, this training is built on calm breathing, Trataka (focused gazing), eye exercises, and heightened sensory awareness. When visual distractions are removed in a relaxed state, children learn to quiet mental chatter and sharpen concentration.\n\nAlongside academic focus, performing these activities in front of peers and parents helps eliminate stage fear, boosts self-control, and builds lasting self-confidence.",
                'image_url' => asset('images/video-midbrain.png'),
                'date' => '18 Dec 2026',
                'uploaded' => false,
            ],
            [
                'id' => null,
                'title' => 'Why Yoga Nidra, Trataka & Pranayama Help Restless or Stubborn Kids',
                'slug' => 'yoga-nidra-trataka-pranayama-for-kids',
                'category' => 'Yoga & Mindfulness',
                'author' => 'Dr. Mahesh Sahu (PT)',
                'excerpt' => 'How ancient Gurukulam practices like Yog Nidra and Trataka calm mood swings, irritability, and distraction in growing children.',
                'content' => "Irritability, stubborn behaviour, and frequent mood swings in children are often signs of an overstimulated nervous system rather than 'bad habits'.\n\nEvery Sunday Offline Mega Class at Medhaversum Gurukulam blends physical movement (Surya Namaskar, Zumba, Ashtang Yoga) with deep relaxation practices — especially Trataka and Yoga Nidra after the lunch break. Trataka strengthens visual concentration and reduces eye strain, while Yoga Nidra guides the brain into deep restorative rest.\n\nCombined with healthy classroom nutrition (no junk food) and positive peer interaction, children develop emotional balance, respect for instructions, and sharper memory.",
                'image_url' => asset('images/video-parent-story.png'),
                'date' => '15 Dec 2026',
                'uploaded' => false,
            ],
        ];
    }
}
