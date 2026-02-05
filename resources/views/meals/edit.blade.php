@extends('layouts.admin-layout')

@section('title', 'Update Meal')

@section('content')
    <h1 class="my-3">Update Meal</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('meals.update', $meal->id) }}" enctype="multipart/form-data" method="post">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name">Name</label>
                    <input value="{{ $meal->name }}" type="text" class="form-control" name="name" id="">
                </div>
                <div class="mb-3">
                    <label for="description">description</label>
                    <input value="{{ $meal->description }}" type="text" class="form-control" name="description" id="">
                </div>
                <div class="mb-3">
                    <label for="price">price</label>
                    <input value="{{ $meal->price }}" type="text" class="form-control" name="price" id="">
                </div>
                <div class="mb-3">
                    <label for="image">image</label>
                    <img src="{{ asset('storage/' . $meal->image) }}" width="100" alt="">
                    <input type="file" type="text" class="form-control" name="image" id="">
                </div>
                <div class="mb-3">
                    <select class="form-select" name="category_id" id="">
                        @foreach ($categories as $category)
                            @if ($category->id == $meal->category_id)
                                <option value="{{ $category->id }}" selected>{{ $category->name }}</option>
                            @else
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-warning">Send</button>
                </div>
            </form>
        </div>
    </div>

@endsection