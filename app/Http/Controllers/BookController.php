<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $author = $request->query('author', '');
        $availability = $request->query('availability');

        $allowedSorts = ['title', 'pages'];
        $sort = $request->query('sort', 'title');

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'title';
        }

        $query = Book::with('author');

        if ($search !== '') {
            $query->where('title', 'LIKE', '%' . $search . '%');
        }

        if ($author !== '') {
            $query->where('author_id', $author);
        }

        if ($availability !== null && $availability !== '') {
            $query->where('is_available', $availability);
        }

        $query->orderBy($sort);

        $books = $query->paginate(7)->withQueryString();
        $authors = Author::all();

        return view('books.index', compact(
            'books',
            'authors',
            'search',
            'author',
            'availability',
            'sort'
        ));
    }

    public function create()
    {
        Gate::authorize('create', Book::class);

        return view('books.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Book::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_name' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'pages' => 'required|integer|min:1',
            'is_available' => 'required|boolean',
        ]);

        $author = Author::firstOrCreate([
            'name' => trim($validated['author_name']),
        ]);

        unset($validated['author_name']);
        $validated['author_id'] = $author->id;

        $book = Book::create($validated);

        Log::info('Book saved', [
            'id' => $book->id,
        ]);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book added successfully!');
    }

    public function show(Book $book)
    {
        $book->load('author');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        Gate::authorize('update', $book);

        $book->load('author');

        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        Gate::authorize('update', $book);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_name' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'pages' => 'required|integer|min:1',
            'is_available' => 'required|boolean',
        ]);

        $author = Author::firstOrCreate([
            'name' => trim($validated['author_name']),
        ]);

        unset($validated['author_name']);
        $validated['author_id'] = $author->id;

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        Gate::authorize('delete', $book);

        abort_if(
            $book->author->books()->count() === 1,
            403
        );

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Book deleted successfully!');
    }

    public function featured()
    {
        $books = Book::with('author')
            ->where('is_available', true)
            ->latest()
            ->take(3)
            ->get();

        return view('books.featured', compact('books'));
    }
}
