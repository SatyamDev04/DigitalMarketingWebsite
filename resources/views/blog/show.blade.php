@extends('layouts.app')
@section('content')

<section class="page-hero page-hero-sm">
    <div class="container">
        <a href="{{ route('blog.index') }}" class="back-link"><i class="fas fa-arrow-left"></i> Back to Blog</a>
    </div>
</section>

<section class="section blog-post-section">
    <div class="container">
        <div class="blog-post-grid">

            <article class="blog-post-content" data-aos="fade-up">
                <div class="post-meta">
                    <span><i class="far fa-calendar"></i> {{ $post->published_at?->format('d F Y') }}</span>
                    <span><i class="far fa-clock"></i> {{ $post->read_time }} min read</span>
                </div>

                <h1>{{ $post->title }}</h1>
                <p class="post-excerpt">{{ $post->excerpt }}</p>

                @if($post->image)
                <div class="post-featured-img">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" loading="lazy">
                </div>
                @endif

                <div class="post-body prose">
                    {!! $post->content !!}
                </div>

                <div class="post-disclaimer">
                    <i class="fas fa-circle-info"></i>
                    <p>The information in this article is provided for educational purposes. Results described are illustrative. Individual outcomes from digital marketing vary based on industry, budget, competition, and execution. NexusGrow Digital does not guarantee specific results.</p>
                </div>
            </article>

            <aside class="blog-sidebar">
                <div class="sidebar-card">
                    <h3>Free Strategy Call</h3>
                    <p>Want expert advice on your digital marketing? Book a free 30-min call with our team.</p>
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-block">Book Free Call</a>
                </div>

                @if($relatedPosts->count())
                <div class="sidebar-card">
                    <h3>Related Articles</h3>
                    <ul class="related-posts">
                        @foreach($relatedPosts as $related)
                        <li>
                            <a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a>
                            <span>{{ $related->published_at?->format('d M Y') }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </aside>
        </div>
    </div>
</section>

@endsection
