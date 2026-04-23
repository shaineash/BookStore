<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller 
{
    public function index()
    {
        $books = Book::all();
        return view('index', ['items' => $books]); // <-- removed 'book.'
    }

    public function create()
    {
        return view('create'); // <-- removed 'book.'
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('edit', ['item' => $book]); // <-- removed 'book.'
    }

    public function store(Request $request)
    {
        $request->validate([
            'Book_Name' => 'required|string|max:255',
            'Book_Author' => 'required|string|max:255',
            'Book_Stock' => 'required|integer',
            'Book_Date' => 'required|date'
        ]);

        Book::create($request->only(['Book_Name','Book_Author','Book_Stock','Book_Date']));
        return redirect('/books/list')->with('success', 'Book added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Book_Name' => 'required|string|max:255',
            'Book_Author' => 'required|string|max:255',
            'Book_Stock' => 'required|integer',
            'Book_Date' => 'required|date'
        ]);

        Book::findOrFail($id)->update($request->only(['Book_Name','Book_Author','Book_Stock','Book_Date']));
        return redirect('/books/list')->with('success', 'Book updated successfully!');
    }

    public function destroy($id)
    {
        Book::findOrFail($id)->delete();
        return redirect('/books/list')->with('success', 'Book deleted successfully!');
    }
}