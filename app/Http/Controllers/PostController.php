<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('pages.posts.index', [
            'posts' => Post::query()
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->paginate(8),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_published, 404);

        return view('pages.posts.show', [
            'post' => $post,
            'related' => Post::query()
                ->where('is_published', true)
                ->whereKeyNot($post->getKey())
                ->orderByDesc('published_at')
                ->limit(3)
                ->get(),
        ]);
    }
}
