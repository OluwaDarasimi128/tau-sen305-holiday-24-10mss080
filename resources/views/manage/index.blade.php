@extends('layouts.app')
@section('title', 'My stories | Campus Journal')
@section('content')
<link rel="stylesheet" href="{{ asset('css/manage.css') }}">
<div class="section-heading">
    <div><span class="eyebrow accent">YOUR WRITING SPACE</span><h2>My stories</h2><p class="muted">Create, publish and manage your own posts.</p></div>
    <a class="btn btn-dark" href="{{ route('my-posts.create') }}">+ Write a story</a>
</div>
<div class="manage-list">
    @forelse ($posts as $post)
        <article class="manage-row">
            <div class="manage-info">
                <span class="category-tag">{{ $post->category->name }}</span>
                <span class="status {{ $post->status }}">{{ ucfirst($post->status) }}</span>
                <h3>{{ $post->title }}</h3>
                <span class="muted">Updated {{ $post->updated_at->format('M d, Y') }}</span>
            </div>
            <div class="manage-actions">
                @if ($post->status === 'published') <a class="btn btn-outline-secondary btn-sm" href="{{ route('posts.show', $post->slug) }}">View</a> @endif
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('my-posts.edit', $post) }}">Edit</a>
                <form method="POST" action="{{ route('my-posts.destroy', $post) }}" onsubmit="return confirm('Delete this story and its comments?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm delete-btn">Delete</button>
                </form>
            </div>
        </article>
    @empty
        <div class="empty-state"><h3>No stories yet.</h3><p>Put your ideas into words.</p><a class="btn btn-dark" href="{{ route('my-posts.create') }}">Write a story</a></div>
    @endforelse
</div>
<div class="pagination-wrap">{{ $posts->links('pagination::bootstrap-5') }}</div>
@endsection
