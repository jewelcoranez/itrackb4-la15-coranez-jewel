<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'bookCount' => Book::count(),
            'authorCount' => Author::count(),
        ]);
    }
}
