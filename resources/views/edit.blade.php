@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Book</h1>
    
    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ url('books/'.$item->id) }}" method="POST" class="book-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="Book_Name">Book Name:</label>
            <input type="text" name="Book_Name" id="Book_Name" value="{{ old('Book_Name', $item->Book_Name) }}" required>
        </div>

        <div class="form-group">
            <label for="Book_Author">Author:</label>
            <input type="text" name="Book_Author" id="Book_Author" value="{{ old('Book_Author', $item->Book_Author) }}" required>
        </div>

        <div class="form-group">
            <label for="Book_Stock">Stock:</label>
            <input type="number" name="Book_Stock" id="Book_Stock" min="0" value="{{ old('Book_Stock', $item->Book_Stock) }}" required>
        </div>

        <div class="form-group">
            <label for="Book_Date">Publication Date:</label>
            <input type="date" name="Book_Date" id="Book_Date" value="{{ old('Book_Date', $item->Book_Date) }}" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Book</button>
            <a href="/books/list" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection