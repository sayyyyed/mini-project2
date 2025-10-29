@extends('layouts.app')

@section('content')
<h1>Faculty Announcements</h1>

<!-- Filter dan Search (tetap sama) -->
<form method="GET" class="mb-4">
    <!-- ... (kode filter sebelumnya) -->
</form>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('announcements.create') }}" class="btn btn-success mb-3">Add New Announcement</a>
<a href="{{ route('announcements.export.pdf') }}" class="btn btn-info mb-3">Export to PDF</a> <!-- Fitur Unik 3 -->

<div class="row">
    @foreach($announcements as $announcement)
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $announcement->title }}</h5>
                <p class="card-text">{{ Str::limit($announcement->content, 100) }}</p>
                <p class="text-muted">Category: {{ ucfirst($announcement->category) }}</p>
                <p>Likes: {{ $announcement->likes }}</p> <!-- Fitur Unik 2 -->
                <a href="{{ route('announcements.show', $announcement) }}" class="btn btn-primary">View</a>
                <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                <!-- Fitur Unik 2: Like Button -->
                <form action="{{ route('announcements.like', $announcement) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm">👍 Like</button>
                </form>
            </div>
            <!-- Fitur Unik 2: Comments Section -->
            <div class="card-footer">
                <h6>Comments</h6>
                @if($announcement->comments)
                    @foreach($announcement->comments as $comment)
                    <p><strong>{{ $comment['name'] }}:</strong> {{ $comment['comment'] }} <small>({{ $comment['created_at'] }})</small></p>
                    @endforeach
                @endif
                <form action="{{ route('announcements.comment', $announcement) }}" method="POST">
                    @csrf
                    <input type="text" name="name" class="form-control mb-2" placeholder="Your Name" required>
                    <textarea name="comment" class="form-control mb-2" placeholder="Add a comment" required></textarea>
                    <button type="submit" class="btn btn-secondary btn-sm">Comment</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection