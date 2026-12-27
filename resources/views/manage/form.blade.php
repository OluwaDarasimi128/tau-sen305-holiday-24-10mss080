@extends('layouts.app')
@section('title', ($post->exists ? 'Edit story' : 'Write story') . ' | Campus Journal')
@section('content')
<link rel="stylesheet" href="{{ asset('css/manage.css') }}">
<section class="editor-panel">
    <a class="back-link" href="{{ route('my-posts.index') }}">← My stories</a>
    <h1>{{ $post->exists ? 'Edit your story.' : 'Write your story.' }}</h1>
    <p class="muted">Save a draft or publish when you are ready.</p>
    <form method="POST" action="{{ $post->exists ? route('my-posts.update', $post) : route('my-posts.store') }}">
        @csrf
        @if ($post->exists) @method('PUT') @endif
        <div class="form-group">
            <label for="title" class="form-label">Title</label>
            <input id="title" name="title" class="form-control" required maxlength="180" value="{{ old('title', $post->title) }}">
            @error('title') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="category" class="form-label">Category</label>
            <select id="category" name="category_id" class="form-select" required>
                <option value="">Choose a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $post->category_id) === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="body" class="form-label">Your story</label>
            <textarea id="body" name="body" class="form-control" rows="12" maxlength="30000" required>{{ old('body', $post->body) }}</textarea>
            @error('body') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="draft" @selected(old('status', $post->status) !== 'published')>Draft (private)</option>
                <option value="published" @selected(old('status', $post->status) === 'published')>Published (public)</option>
            </select>
            @error('status') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <button class="btn btn-dark">Save story</button>
        <a class="btn btn-outline-secondary" href="{{ route('my-posts.index') }}">Cancel</a>
    </form>
</section>
@endsection
