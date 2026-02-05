<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href=" {{ route('home') }}">Resturant</a>
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavId">
                <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}" aria-current="page">Home
                            <span class="visually-hidden">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Link</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light text-danger" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light text-danger"
                            href="{{ route('register') }}">Register</a>
                    </li>
                </ul>
                <form class="d-flex my-2 my-lg-0" method="GET" action="{{ route('search') }}">
                    <input class="form-control me-sm-2" type="text" placeholder="Search" name="searchText" />
                    <button class="btn btn-outline-success my-2 my-sm-0" type="submit">
                        Search
                    </button>
                </form>
            </div>
        </div>
    </nav>
    <div class="container">
        @if($meals->isEmpty())
            <h1 class="alert alert-danger">No results found</h1>
        @endif
        <div class="row">
            <h1>The Results For Searching = {{ $searchText }}</h1>
            @foreach ($meals as $meal)
                <div class="col-md-4">
                    <div class="card">
                        <img class="card-img-top" class="img-fluid" src="{{ asset('storage/' . $meal->image) }}"
                            alt="Title" />
                        <div class="card-body">
                            <h4 class="card-title">{{ $meal->name }}</h4>
                            <p class="card-text text-muted">{{ $meal->description }}</p>
                            <p class="card-text fw-bold "><del class="text-muted">8500</del> {{ $meal->price }}</p>
                            <a href="{{ route('meals.show', $meal->id) }}" class="card-text fw-bold  btn btn-warning">More
                                Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
            {{-- {{ $meals->links('pagination::bootstrap-5') }} --}}
        </div>
        <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>