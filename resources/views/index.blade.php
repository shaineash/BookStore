@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Books List</h1>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <table class="books-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Author</th>
                <th>Stock</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $book)
            <tr>
                <td>{{ $book->Book_Name }}</td>
                <td>{{ $book->Book_Author }}</td>
                <td>{{ $book->Book_Stock }}</td>
                <td>{{ $book->Book_Date }}</td>
                <td>
                    <a href="/books/{{ $book->id }}/edit" class="btn-edit">Edit</a>
                    <form action="/books/{{ $book->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this book?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="empty-state">No books found. Click "Add New Book" to get started!</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="form-actions" style="margin-top: 20px;">
        <a href="/books" class="btn btn-secondary">Back</a>
        <a href="/books/create" class="btn btn-primary">Add New Book</a>
    </div>
</div>
@endsection