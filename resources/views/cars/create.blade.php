@extends('layouts.app')

@section('content')

<div class="container">
    <h1>Pridėti automobilį</h1>

    {{-- Visų klaidų rodymas --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cars.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        {{-- Markė --}}
        <div class="mb-3">
            <label class="form-label">Markė</label>

            <input type="text"
                   name="brand"
                   value="{{ old('brand') }}"
                   class="form-control">

            @error('brand')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Modelis --}}
        <div class="mb-3">
            <label class="form-label">Modelis</label>

            <input type="text"
                   name="model"
                   value="{{ old('model') }}"
                   class="form-control">

            @error('model')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Valstybinis numeris --}}
        <div class="mb-3">
            <label class="form-label">Valstybinis numeris</label>

            <input type="text"
                   name="plate_number"
                   value="{{ old('plate_number') }}"
                   class="form-control">

            @error('plate_number')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- VIN --}}
        <div class="mb-3">
            <label class="form-label">VIN numeris</label>

            <input type="text"
                   name="vin"
                   value="{{ old('vin') }}"
                   class="form-control">

            @error('vin')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Metai --}}
        <div class="mb-3">
            <label class="form-label">Pagaminimo metai</label>

            <input type="number"
                   name="year"
                   value="{{ old('year') }}"
                   class="form-control">

            @error('year')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Rida --}}
        <div class="mb-3">
            <label class="form-label">Rida</label>

            <input type="number"
                   name="mileage"
                   value="{{ old('mileage') }}"
                   class="form-control">

            @error('mileage')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Kaina --}}
        <div class="mb-3">
            <label class="form-label">Kaina</label>

            <input type="number"
                   step="0.01"
                   name="price"
                   value="{{ old('price') }}"
                   class="form-control">

            @error('price')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">

            <label class="form-label">
                Automobilio nuotraukos
            </label>

            <input type="file"
                   name="images[]"
                   multiple
                   class="form-control">

            @error('images')
            <div class="text-danger">
                {{ $message }}
            </div>
            @enderror

        </div>

        <button type="submit" class="btn btn-primary">
            Išsaugoti
        </button>

    </form>
</div>

@endsection
