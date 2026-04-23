@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add New Book</h1>
    
    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <form action="/books" method="POST" class="book-form">
        @csrf
        <div class="form-group">
            <label for="Book_Name">Book Name:</label>
            <input type="text" name="Book_Name" id="Book_Name" 
                   value="{{ old('Book_Name') }}" 
                   placeholder="Enter book title" required>
        </div>
        
        <div class="form-group">
            <label for="Book_Author">Author:</label>
            <input type="text" name="Book_Author" id="Book_Author" 
                   value="{{ old('Book_Author') }}" 
                   placeholder="Enter author name" required>
        </div>
        
        <div class="form-group">
            <label for="Book_Stock">Stock:</label>
            <input type="number" name="Book_Stock" id="Book_Stock" 
                   value="{{ old('Book_Stock') }}" 
                   placeholder="Number of copies" min="0" required>
        </div>
        
        <div class="form-group">
            <label for="Book_Date">Publication Date:</label>
            <input type="date" name="Book_Date" id="Book_Date" 
                   value="{{ old('Book_Date', date('Y-m-d')) }}" required>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Book</button>
            <a href="/books/list" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
