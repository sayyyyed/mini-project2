@extends('layouts.app')

@section('content')
<h1>{{ $announcement->title }}</h1>
<p><strong>Category:</strong> {{ ucfirst($announcement->category) }}</p>
<p>{{ $announcement->content }}</p>
<a href="{{ route('announcements.index') }}" class="btn btn-secondary">Back</a>
@endsection