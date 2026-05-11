@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Automobilių sąrašas</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('cars.create') }}"
       class="btn btn-primary mb-3">
        Pridėti automobilį
    </a>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>ID</th>
                <th>Markė</th>
                <th>Modelis</th>
                <th>Numeris</th>
                <th>VIN</th>
                <th>Metai</th>
                <th>Rida</th>
                <th>Kaina</th>
                <th>Veiksmai</th>
            </tr>
        </thead>

        <tbody>

            @foreach($cars as $car)

                <tr>
                    <td>{{ $car->id }}</td>
                    <td>{{ $car->brand }}</td>
                    <td>{{ $car->model }}</td>
                    <td>{{ $car->plate_number }}</td>
                    <td>{{ $car->vin }}</td>
                    <td>{{ $car->year }}</td>
                    <td>{{ $car->mileage }} km</td>
                    <td>{{ $car->price }} €</td>

                    <td>

                        <a href="{{ route('cars.edit', $car->id) }}"
                           class="btn btn-warning btn-sm">
                            Redaguoti
                        </a>

                        <form action="{{ route('cars.destroy', $car->id) }}"
                              method="POST"
                              style="display:inline-block">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Ištrinti
                            </button>

                        </form>

                    </td>
                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection
