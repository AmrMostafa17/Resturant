@extends('layouts.admin-layout')

@section('title','Dashboard') 

@section('content')
    <h1 class="my-3">Welcome To Dashboard</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Add New Category</a>
@endsection