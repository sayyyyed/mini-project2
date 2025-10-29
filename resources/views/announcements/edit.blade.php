@extends('layouts.app')

@section('content')
<h1>Edit Announcement</h1>
<form action="{{ route('announcements.update', $announcement) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" class="form-control" id="title" value="{{ $announcement->title }}" required>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Content</label>
        <textarea name="content" class="form-control" id="content" rows="5" required>{{ $announcement->content }}</textarea>
    </div>
    <div class="mb-3">
        <label for="category" class="form-label">Category</label>
        <select name="category" class="form-select" id="category" required>
            <option value="akademik" {{ $announcement->category == 'akademik' ? 'selected' : '' }}>Akademik</option>
            <option value="non-akademik" {{ $announcement->category == 'non-akademik' ? 'selected' : '' }}>Non-Akademik</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('announcements.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection