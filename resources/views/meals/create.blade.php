@extends('layouts.admin-layout')

@section('title', 'Create Meal')

@section('content')
    <h1 class="my-3">Add New Meal</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('meals.store') }}" enctype="multipart/form-data" method="post">
                @csrf
                <div class="mb-3">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" name="name" id="">
                </div>
                <div class="mb-3">
                    <label for="description">description</label>
                    <input type="text" class="form-control" name="description" id="">
                </div>
                <div class="mb-3">
                    <label for="price">price</label>
                    <input type="text" class="form-control" name="price" id="">
                </div>
                <div class="mb-3">
                    <label for="image">image</label>
                    <input type="file" class="form-control" name="image" id="">
                </div>
                <div class="mb-3">
                    <select class="form-select" name="category_id" id="">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Send</button>
                </div>
            </form>
        </div>
    </div>

@endsection