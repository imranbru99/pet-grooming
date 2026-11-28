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

        return back()->with('success', 'Thanks! Whiskerwell will follow up within one business day.');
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
            'full-groom' => [
                'title' => 'Full Groom',
                'summary' => 'Bath, dry, haircut, nails, and ears with coat notes saved.',
                'body' => 'Full grooms include style confirmation from prior photos so the cut matches what you loved last time.',
                'image' => 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'bath-brush' => [
                'title' => 'Bath & Brush',
                'summary' => 'Spa bath, blowout, and brush-out without a full restyle.',
                'body' => 'Ideal between cuts when coats need refresh without changing the silhouette.',
                'image' => 'https://images.unsplash.com/photo-1535294435445-d7249524ef2e?auto=format&fit=crop&w=1600&q=80',
            ],
            'breed-cut' => [
                'title' => 'Breed-Specific Cut',
                'summary' => 'Cuts tuned to breed standards and climate comfort.',
                'body' => 'We balance show-inspired outlines with Austin heat so pets stay comfortable outdoors.',
                'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80',
            ],
            'deshed-package' => [
                'title' => 'Deshed Package',
                'summary' => 'Undercoat release with specialized tools and conditioner steps.',
                'body' => 'Deshed visits reduce tumbleweed at home and include product recommendations for the coat type.',
                'image' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80',
            ],
            'nail-ear-care' => [
                'title' => 'Nail & Ear Care',
                'summary' => 'Standalone nail trim and ear cleaning add-ons.',
                'body' => 'Quick add-ons keep hygiene current between full grooms.',
                'image' => 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1600&q=80',
            ],
            'puppy-intro' => [
                'title' => 'Puppy Intro Session',
                'summary' => 'Gentle first-visit acclimation with short handling blocks.',
                'body' => 'Puppy intros build positive dryer and table habits before the first full groom.',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
