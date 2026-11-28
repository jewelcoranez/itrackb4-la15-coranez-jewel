
@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container mt-5">

    {{-- Homepage Banner --}}
    <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
        <div class="container-fluid py-4">

            <h2 class="display-5 fw-bold">
                Discover and Explore Amazing Books
            </h2>

            <p class="col-md-8 fs-5">
                Browse our collection of books, discover different authors,
                and find your next favorite story.
            </p>

            <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg">
                Explore Books
            </a>

        </div>
    </div>

    {{-- Live Counts --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card shadow-sm p-4 text-center">
                <h4>Total Books</h4>
                <h2 class="text-primary">{{ $bookCount }}</h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-4 text-center">
                <h4>Total Authors</h4>
                <h2 class="text-success">{{ $authorCount }}</h2>
            </div>
        </div>

    </div>

    {{-- Developer Profile --}}
    <div class="card shadow-sm p-4 mb-5">
        <div class="row align-items-center">

            <div class="col-md-3 text-center mb-3 mb-md-0">
                <img src="{{ asset('img/profile.jpg') }}"
                     width="150"
                     height="150"
                     class="rounded-circle"
                     style="object-fit: cover;"
                     alt="Profile Photo">
            </div>

            <div class="col-md-9">
                <h4>About the Developer</h4>

                <p class="mb-1">
                    <strong>Name:</strong> Jewel V. Coranez
                </p>

                <p class="mb-1">
                    <strong>Course:</strong> BS Information Technology
                </p>

                <p class="mb-1">
                    <strong>Year:</strong> 4th Year
                </p>

                <p class="mb-1">
                    <strong>Block:</strong> 4C
                </p>
            </div>

        </div>
    </div>

</div>
@endsection
