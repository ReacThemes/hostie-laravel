<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /** view => posts per page */
    private const LAYOUTS = [
        'Frontend.Pages.blog' => 9,
        'Frontend.Pages.blogGrid' => 8,
        'Frontend.Pages.blogList' => 5,
    ];

    public function index(Request $request, string $view = 'Frontend.Pages.blog')
    {
        $query = Post::published()->latest('published_at');

        if ($cat = $request->string('category')->trim()->value()) {
            $query->where('category', $cat);
        }
        if ($tag = $request->string('tag')->trim()->value()) {
            $query->whereJsonContains('tags', $tag);
        }
        if ($s = $request->string('s')->trim()->value()) {
            $like = '%'.addcslashes($s, '%_\\').'%';
            $query->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('content', 'like', $like));
        }

        return view($view, [
            'posts' => $query->paginate(self::LAYOUTS[$view])->withQueryString(),
            'sidebar' => $this->sidebar(),
            'bodyClass' => '',
        ]);
    }

    public function grid(Request $request)
    {
        return $this->index($request, 'Frontend.Pages.blogGrid');
    }

    public function list(Request $request)
    {
        return $this->index($request, 'Frontend.Pages.blogList');
    }

    public function show(Request $request, string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        // Drafts are only visible to admins (preview).
        $visible = $post->status === 'published' && $post->published_at <= now();
        abort_unless($visible || $request->user()?->isAdmin(), 404);

        return view('Frontend.Pages.blogDetails', [
            'post' => $post,
            'postHtml' => RichContentRenderer::make((string) $post->content)->fileAttachmentsDisk('public')->toHtml(),
            'readMinutes' => max(1, (int) ceil(str_word_count(strip_tags((string) $post->content)) / 200)),
            'sidebar' => $this->sidebar(),
            'bodyClass' => '',
        ]);
    }

    /** Old static URL: send visitors to the newest post (or the blog index). */
    public function legacyDetails()
    {
        $post = Post::published()->latest('published_at')->first();

        return $post ? redirect($post->url(), 301) : redirect()->route('blog');
    }

    private function sidebar(): array
    {
        $published = Post::published();

        return [
            'categories' => (clone $published)->whereNotNull('category')->selectRaw('category, count(*) as total')->groupBy('category')->orderBy('category')->get(),
            'recent' => (clone $published)->latest('published_at')->limit(3)->get(),
            'tags' => (clone $published)->pluck('tags')->flatten()->filter()->countBy()->sortDesc()->keys()->take(12),
        ];
    }
}
