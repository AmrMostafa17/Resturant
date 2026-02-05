@extends('layouts.admin-layout')

@section('title','Meals') 

@section('content')
    <h1 class="my-3">Welcome To Meals</h1>
    <a href="{{ route('meals.create') }}" class="btn btn-primary">Add New Meal</a>
    <table class=" my-3 table table-dark table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Image</th>
                <th>Category Name</th>
                <th>Show</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($meals as $meal)
                <tr>
                    <td>{{ $meal->id }}</td>
                    <td>{{ $meal->name }}</td>
                    <td>{{ $meal->description }}</td>
                    <td>{{ $meal->price }}</td>
                    <td>
                        <img src="{{ asset('storage/'.$meal->image ) }}" width="100" alt="">
                    </td>
                    <td>{{ $meal->category->name }}</td>
                    <td>
                        <a href="{{ route('meals.edit',$meal->id) }}" class="btn btn-warning">Edit</a>
                    </td>
                    <td>
                        <a href="{{ route('meals.show',$meal->id) }}" class="btn btn-success">Show</a>
                    </td>
                    <td>
                        <form action="{{ route('meals.destroy',$meal->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button onclick="confirm('You Are Sure ?')" type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection