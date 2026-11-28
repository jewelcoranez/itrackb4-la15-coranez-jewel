
@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
<div class="container mt-5 text-center">
    <h1 class="display-1 fw-bold">500</h1>

    <h2>Internal Server Error</h2>

    <p class="text-muted">
        Something went wrong on our server. Please try again later.
    </p>

    <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">
        Back to the Books List
    </a>
</div>
@endsection
