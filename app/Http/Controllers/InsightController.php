<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InsightController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::published()
            ->when($request->filled('q'), fn ($q) => $q->where(function ($q) use ($request) {
                $term = '%'.$request->string('q')->trim().'%';
                $q->where('title', 'like', $term)
                    ->orWhere('excerpt', 'like', $term)
                    ->orWhere('body', 'like', $term);
            }))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')->toString()))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $featured = null;
        if ($posts->currentPage() === 1 && ! $request->filled('q') && ! $request->filled('category')) {
            $featured = $posts->first();
        }

        return view('insights.index', [
            'posts' => $posts,
            'featured' => $featured,
            'categories' => [
                'gateway-services' => 'Gateway Services',
                'infrastructure' => 'Infrastructure',
                'digital-trade' => 'Digital Trade',
                'network-partnerships' => 'Network & Partnerships',
            ],
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->published_at && $post->published_at->isPast(), 404);

        return view('insights.show', [
            'post' => $post,
            'recent' => Post::published()->whereKeyNot($post->id)->latest('published_at')->limit(3)->get(),
        ]);
    }
}
