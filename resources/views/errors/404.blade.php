
@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="container mt-5 text-center">
    <h1 class="display-1 fw-bold">404</h1>

    <h2>Page Not Found</h2>

    <p class="text-muted">
        Sorry, the page you are looking for could not be found.
    </p>

    <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">
        Back to the Books List
    </a>
</div>
@endsection
