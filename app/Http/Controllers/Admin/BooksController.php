<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin\Books;
use Illuminate\Http\Request;
use App\Models\Admin\Category;
use App\Http\Controllers\Controller;

class BooksController extends Controller
{
    public function index()
    {
        $books = Books::all(); 
        return view('admin.cores.books.index', compact('books'));
    }
    public function create()
    {
        $categories = Category::all(); 
        return view('admin.cores.books.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|string|unique:books,book_id',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'published_year' => 'required|integer',
            'isbn' => 'required|string|unique:books,isbn',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer|min:1',
        ]);
        
        Books::create($request->all());

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }
    
    public function edit($id)
    {
        $books = Books::findOrFail($id);
        $categories = Category::all();
        return view('admin.cores.books.edit', [
        'book' => $books,
        'categories' => $categories,
    ]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'published_year' => 'required|integer',
            'isbn' => 'required|string|unique:books,isbn,' . $id,
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $books = Books::findOrFail($id);
        $books->update($request->all());

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }
    public function destroy($id)
    {
        $book = Books::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
