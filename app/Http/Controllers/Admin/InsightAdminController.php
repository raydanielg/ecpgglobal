<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InsightAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.insights.index', [
            'posts' => Post::latest('created_at')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.insights.form', ['post' => new Post]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['published_at'] = $request->boolean('publish') ? ($data['published_at'] ?? now()) : null;

        Post::create($data);

        return redirect()->route('dashboard.insights.index')->with('status', 'Post created.');
    }

    public function edit(Post $post): View
    {
        return view('admin.insights.form', ['post' => $post]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request);
        $data['published_at'] = $request->boolean('publish')
            ? ($post->published_at ?? now())
            : null;

        $post->update($data);

        return redirect()->route('dashboard.insights.index')->with('status', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return back()->with('status', 'Post deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:gateway-services,infrastructure,digital-trade,network-partnerships'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
        ]);
    }
}
