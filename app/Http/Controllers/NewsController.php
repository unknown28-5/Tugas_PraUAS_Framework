<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class NewsController extends Controller
{
    public function home()
    {
        // Berita slider: terbit + ditandai slider, maksimal 5
        $sliderPosts = Post::published()
            ->where('is_featured', true)
            ->with('category')
            ->latest('published_at')
            ->take(5)
            ->get();

        // 4 berita terbaru untuk kolom "Terkini"
        $trendingPosts = Post::published()->with('category')->latest('published_at')->take(4)->get();

        // Berita terbaru, 6 per halaman
        $latestPosts = Post::published()->with(['category', 'user'])->latest('published_at')->paginate(6);

        // Kategori beserta jumlah berita terbit
        $categories = Category::withCount(['posts' => fn ($query) => $query->published()])
            ->orderByDesc('posts_count')
            ->get();

        return view('front.home', compact('sliderPosts', 'trendingPosts', 'latestPosts', 'categories'));
    }

    public function show(Post $post)
    {
        // Berita draft tidak boleh dibuka pengunjung
        abort_unless($post->is_published, 404);

        $post->load(['category', 'user']);

        $relatedPosts = Post::published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestPosts = Post::published()->where('id', '!=', $post->id)->latest('published_at')->take(5)->get();

        return view('front.show', compact('post', 'relatedPosts', 'latestPosts'));
    }

    public function category(Category $category)
    {
        $posts = $category->posts()
            ->published()
            ->with(['category', 'user'])
            ->latest('published_at')
            ->paginate(9);

        return view('front.category', compact('category', 'posts'));
    }
}