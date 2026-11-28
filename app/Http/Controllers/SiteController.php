<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Cheekcanvas will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'full-face-design' => [
                'title' => 'Full-Face Design',
                'summary' => 'Detailed animal, superhero, and fantasy faces for birthdays.',
                'body' => 'Cheekcanvas times designs against guest count so lines stay friendly.',
                'image' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80',
            ],
            'cheek-art' => [
                'title' => 'Cheek Art',
                'summary' => 'Fast cheek gems and mini designs for high-volume parties.',
                'body' => 'Cheek menus keep festival and school events moving.',
                'image' => 'https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1600&q=80',
            ],
            'glitter-bar' => [
                'title' => 'Glitter Bar',
                'summary' => 'Safe glitter and gem stations with artist supervision.',
                'body' => 'Glitter kits include wipe stock and allergy notes for parents.',
                'image' => 'https://images.unsplash.com/photo-1560421683-6856ea585c78?auto=format&fit=crop&w=1600&q=80',
            ],
            'festival-artist-block' => [
                'title' => 'Festival Artist Block',
                'summary' => 'Multi-hour blocks with shade tents and queue boards.',
                'body' => 'Festival jobs include break schedules and spare sponge packs.',
                'image' => 'https://images.unsplash.com/photo-1516627142030-a162ef3f0389?auto=format&fit=crop&w=1600&q=80',
            ],
            'adult-metallics' => [
                'title' => 'Adult Metallics',
                'summary' => 'Festival and nightlife metallics with bold line work.',
                'body' => 'Adult menus book separately from kids blocks for pacing.',
                'image' => 'https://images.unsplash.com/photo-1606092195730-5d7b9af1efc5?auto=format&fit=crop&w=1600&q=80',
            ],
            'party-package' => [
                'title' => 'Party Package',
                'summary' => 'Combined face painting and glitter for home parties.',
                'body' => 'Packages include travel window and design board choice.',
                'image' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
