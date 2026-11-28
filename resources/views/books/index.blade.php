
@extends('layouts.app')

@section('title', 'Books')

@section('content')

<div class="container mt-4">

    <h2 class="mt-4">BOOK LIST</h2>

  
    @can('create', App\Models\Book::class)
        <a href="{{ route('books.create') }}"
           class="btn btn-primary mb-3">
            Add Book
        </a>
    @endcan

  
    @cannot('create', App\Models\Book::class)
        <p class="text-muted small">
            You are viewing this list in read-only mode.
        </p>
    @endcannot

  
    <form action="{{ route('books.index') }}" method="GET" class="mb-4">

        <div class="row g-3">

            <div class="col-md-3">
                <label for="search" class="form-label">Search Book Title</label>
                <input type="text"
                       name="search"
                       id="search"
                       class="form-control"
                       placeholder="Enter book title..."
                       value="{{ $search }}">
            </div>

            <div class="col-md-3">
                <label for="author" class="form-label">Author</label>
                <select name="author" id="author" class="form-select">
                    <option value="">All Authors</option>

                    @foreach ($authors as $item)
                        <option value="{{ $item->id }}"
                            {{ $author == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="availability" class="form-label">Availability</label>
                <select name="availability" id="availability" class="form-select">
                    <option value="">All</option>
                    <option value="1"
                        {{ $availability === '1' ? 'selected' : '' }}>
                        Available
                    </option>
                    <option value="0"
                        {{ $availability === '0' ? 'selected' : '' }}>
                        Not Available
                    </option>
                </select>
            </div>

            <div class="col-md-3">
                <label for="sort" class="form-label">Sort By</label>
                <select name="sort" id="sort" class="form-select">
                    <option value="title"
                        {{ $sort === 'title' ? 'selected' : '' }}>
                        Title
                    </option>
                    <option value="pages"
                        {{ $sort === 'pages' ? 'selected' : '' }}>
                        Pages
                    </option>
                </select>
            </div>

        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                Clear
            </a>
        </div>

    </form>

    {{-- Active Filter --}}
    <div class="alert alert-info">
        <strong>Active Filter:</strong>

        @if ($author !== '')
            Author ID: {{ $author }}
        @else
            None
        @endif

        @if ($search !== '')
            | Search: {{ $search }}
        @endif

        @if ($availability !== null && $availability !== '')
            | Availability:
            {{ $availability === '1' ? 'Available' : 'Not Available' }}
        @endif

        | Sort: {{ ucfirst($sort) }}
    </div>

    {{-- Books Table --}}
    <table class="table table-striped table-bordered">

        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Genre</th>
                <th>Pages</th>
                <th>Availability</th>

                @can('create', App\Models\Book::class)
                    <th>Action</th>
                @endcan
            </tr>
        </thead>

        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $books->firstItem() + $loop->index }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author->name ?? 'No Author' }}</td>
                    <td>{{ $book->genre }}</td>
                    <td>{{ $book->pages }}</td>

                    <td>
                        {{ $book->is_available ? 'Available' : 'Not Available' }}
                    </td>

                    @can('create', App\Models\Book::class)
                        <td>
                            @can('update', $book)
                                <a href="{{ route('books.edit', $book) }}"
                                   class="btn btn-warning btn-sm">
                                    EDIT
                                </a>
                            @endcan

                            @can('delete', $book)
                                <form action="{{ route('books.destroy', $book) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this book?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        DELETE
                                    </button>
                                </form>
                            @endcan
                        </td>
                    @endcan
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        NO BOOKS FOUND.
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

    {{-- Pagination Links --}}
    {{ $books->links() }}

</div>

@endsection
