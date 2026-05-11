@extends('layouts.app')

@section('content')

<div class="container">
    <h1>Redaguoti automobilį</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cars.update', $car->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Markė</label>

            <input type="text"
                   name="brand"
                   value="{{ old('brand', $car->brand) }}"
                   class="form-control">

            @error('brand')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Modelis</label>

            <input type="text"
                   name="model"
                   value="{{ old('model', $car->model) }}"
                   class="form-control">

            @error('model')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Valstybinis numeris</label>

            <input type="text"
                   name="plate_number"
                   value="{{ old('plate_number', $car->plate_number) }}"
                   class="form-control">

            @error('plate_number')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">VIN numeris</label>

            <input type="text"
                   name="vin"
                   value="{{ old('vin', $car->vin) }}"
                   class="form-control">

            @error('vin')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Metai</label>

            <input type="number"
                   name="year"
                   value="{{ old('year', $car->year) }}"
                   class="form-control">

            @error('year')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Rida</label>

            <input type="number"
                   name="mileage"
                   value="{{ old('mileage', $car->mileage) }}"
                   class="form-control">

            @error('mileage')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Kaina</label>

            <input type="number"
                   step="0.01"
                   name="price"
                   value="{{ old('price', $car->price) }}"
                   class="form-control">

            @error('price')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">
            Atnaujinti
        </button>

    </form>
</div>

@endsection
