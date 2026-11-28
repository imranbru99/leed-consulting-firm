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

        return back()->with('success', 'Thanks! Leafmark LEED Advisors will follow up within one business day.');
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
            'leed-bdc' => [
                'title' => 'LEED BD+C Consulting',
                'summary' => 'Credit roadmaps and documentation coaching for new construction and major renovations.',
                'body' => 'Leafmark facilitates integrative workshops, assigns credit owners, and keeps evidence packages review-ready through construction.',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80',
            ],
            'leed-om' => [
                'title' => 'LEED O+M Programs',
                'summary' => 'Operational sustainability programs for existing buildings seeking O+M certification.',
                'body' => 'We help facility teams establish policies, metering, and performance periods that match O+M requirements without overwhelming staff.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80',
            ],
            'credit-strategy' => [
                'title' => 'Credit Strategy Workshops',
                'summary' => 'Pressure-test target levels against Midwest climate, utilities, and budget.',
                'body' => 'Early workshops separate easy wins from high-risk credits so fee proposals and design decisions stay aligned.',
                'image' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80',
            ],
            'documentation' => [
                'title' => 'Documentation Management',
                'summary' => 'Task queues, templates, and QA for narratives, calcs, and photo evidence.',
                'body' => 'Leafmark runs documentation sprints with clear owners and internal QA before GBCI submission.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'cx-coordination' => [
                'title' => 'Commissioning Coordination',
                'summary' => 'Align Cx agents, design teams, and LEED credit evidence.',
                'body' => 'We bridge commissioning scopes with LEED documentation so fundamental and enhanced Cx credits do not collide with schedule.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'recertification' => [
                'title' => 'Recertification Support',
                'summary' => 'O+M recertification planning, data collection, and submission coaching.',
                'body' => 'Existing Leafmark and third-party certified assets get structured recertification calendars and evidence refreshes.',
                'image' => 'https://images.unsplash.com/photo-1460472178825-e5240623afd5?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
