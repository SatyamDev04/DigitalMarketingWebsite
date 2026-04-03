<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::published()
            ->latest('published_at')
            ->paginate(9);

        $seo = [
            'title'       => 'Blog — Digital Marketing Insights | NexusGrow Digital',
            'description' => 'Read expert insights on SEO, PPC, social media marketing, content strategy, and digital marketing trends from the NexusGrow Digital team.',
        ];

        return view('blog.index', compact('posts', 'seo'));
    }

    public function show(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $seo = [
            'title'       => $post->meta_title ?: $post->title . ' | NexusGrow Digital',
            'description' => $post->meta_description ?: $post->excerpt,
        ];

        return view('blog.show', compact('post', 'relatedPosts', 'seo'));
    }
}
