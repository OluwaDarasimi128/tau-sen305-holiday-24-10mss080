@extends('layouts.app')

@section('title', 'Explore | Campus Journal')

@section('content')
<section class="hero">
    <span class="eyebrow">THE STUDENT EDITION • 01</span>
    <h1>Ideas worth<br><em>sharing.</em></h1>
    <p>Explore fresh perspectives on technology, campus life and everything in between.</p>
    <span class="hero-number" aria-hidden="true">01</span>
</section>
<section class="blog-list" aria-labelledby="latest">
    <div class="section-heading">
        <div><span class="eyebrow accent">DISCOVER</span><h2 id="latest">Latest stories</h2></div>
        <span class="muted">{{ $posts->total() }} {{ Str::plural('story', $posts->total()) }}</span>
    </div>
    <form method="GET" action="{{ route('home') }}" class="filter-form">
        <div class="filter-search">
            <label for="search">Search stories</label>
            <input id="search" name="search" class="form-control" type="search" value="{{ $search }}" placeholder="Search by title or topic...">
        </div>
        <div>
            <label for="category">Category</label>
            <select id="category" name="category" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories as $item)
                    <option value="{{ $item->slug }}" @selected($category === $item->slug)>{{ $item->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-dark">Filter</button>
        @if ($search !== '' || $category !== '') <a class="btn btn-outline-secondary" href="{{ route('home') }}">Clear</a> @endif
    </form>
    <div class="story-grid">
        @forelse ($posts as $post)
            <article class="story-card">
                <div class="card-top"><span class="category-tag">{{ $post->category->name }}</span><span>{{ $post->published_at->format('M d, Y') }}</span></div>
                <h3><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h3>
                <p>{{ Str::limit($post->body, 140) }}</p>
                <div class="card-bottom"><span>{{ $post->user->name }} · {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}</span><a href="{{ route('posts.show', $post->slug) }}" aria-label="Read {{ $post->title }}">Read →</a></div>
            </article>
        @empty
            <div class="empty-state"><h3>No stories found</h3><p>Try another search or category.</p><a href="{{ route('home') }}">View all stories</a></div>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $posts->links('pagination::bootstrap-5') }}</div>
</section>
@endsection
