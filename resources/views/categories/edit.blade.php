@extends('layouts.admin-layout')

@section('title','Dashboard') 

@section('content')
    <h1 class="my-3">Update Category</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('categories.update',$category->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name">Name</label>
                    <input value="{{ $category->name }}" type="text" class="form-control" name="name" id="">
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-warning">Send</button>
                </div>
            </form>
        </div>
    </div>
    
@endsection