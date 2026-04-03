@extends('layouts.app')
@section('content')

<section class="page-hero">
    <div class="container">
        <h1 data-aos="fade-up">Digital Marketing Blog</h1>
        <p data-aos="fade-up" data-aos-delay="100">Practical insights on SEO, paid media, content strategy, and digital growth.</p>
    </div>
</section>

<section class="section blog-section">
    <div class="container">
        @if($posts->count())
        <div class="blog-grid blog-grid-full">
            @foreach($posts as $i => $post)
            <article class="blog-card" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                @if($post->image)
                    <div class="blog-img">
                        <img src="{{ $post->image }}" alt="{{ $post->title }}" loading="lazy">
                    </div>
                @else
                    <div class="blog-img blog-img-placeholder"><i class="fas fa-newspaper"></i></div>
                @endif
                <div class="blog-body">
                    <div class="blog-meta">
                        <span><i class="far fa-clock"></i> {{ $post->read_time }} min read</span>
                        <span><i class="far fa-calendar"></i> {{ $post->published_at?->format('d M Y') }}</span>
                    </div>
                    <h2><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2>
                    <p>{{ Str::limit($post->excerpt, 150) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="blog-link">Read Article <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="pagination-wrap">
            {{ $posts->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-newspaper"></i>
            <h3>No articles yet</h3>
            <p>Check back soon — our team is working on fresh insights.</p>
        </div>
        @endif
    </div>
</section>

@endsection
