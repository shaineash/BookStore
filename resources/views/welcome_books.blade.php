@extends('layouts.app')

@section('content')
<div class="container">
    <h1 style="font-size: 48px; margin-bottom: 40px;">BOOKS</h1>
    
    <div style="display: flex; gap: 20px; justify-content: center;">
        <a href="/books/create" class="btn btn-primary" style="padding: 15px 40px; font-size: 18px;">Add Book</a>
        <a href="/books/list" class="btn btn-secondary" style="padding: 15px 40px; font-size: 18px;">Book List</a>
    </div>
</div>
@endsection