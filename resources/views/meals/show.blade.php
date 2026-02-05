@extends('layouts.admin-layout')

@section('title', 'Details Meal')

@section('content')
    <h1 class="my-3">Details Meal</h1>
    <div class="row">
        <div class="col-6 mx-auto">
            <div class="card">
                <img class="card-img-top" src="{{ asset('storage/' . $meal->image) }}" class="img-fluid w-50" alt="Title" />
                <div class="card-body">
                    <h4 class="card-title">{{ $meal->name }}</h4>
                    <p class="card-text text-muted">{{ $meal->description }}</p>
                    <p class="card-text">{{ $meal->price}}</p>
                    <p class="card-text">{{ $meal->category->name}}</p>
                </div>
            </div>
        </div>
    </div>


@endsection