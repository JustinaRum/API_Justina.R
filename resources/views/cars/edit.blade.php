@extends('layouts.app')

@section('content')

    <div class="container">

        <h1 class="mb-4">
            Redaguoti automobilį
        </h1>

        {{-- Sėkmės pranešimas --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Klaidos --}}
        @if ($errors->any())
            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>
        @endif

        <form action="{{ route('cars.update', $car->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- MARKĖ --}}
            <div class="mb-3">

                <label class="form-label">
                    Markė
                </label>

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

            {{-- MODELIS --}}
            <div class="mb-3">

                <label class="form-label">
                    Modelis
                </label>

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

            {{-- VALSTYBINIS NUMERIS --}}
            <div class="mb-3">

                <label class="form-label">
                    Valstybinis numeris
                </label>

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

            {{-- VIN --}}
            <div class="mb-3">

                <label class="form-label">
                    VIN numeris
                </label>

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

            {{-- METAI --}}
            <div class="mb-3">

                <label class="form-label">
                    Pagaminimo metai
                </label>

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

            {{-- RIDA --}}
            <div class="mb-3">

                <label class="form-label">
                    Rida
                </label>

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

            {{-- KAINA --}}
            <div class="mb-3">

                <label class="form-label">
                    Kaina (€)
                </label>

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

            {{-- ESAMOS NUOTRAUKOS --}}
            <div class="mb-4">

                <h4>
                    Automobilio nuotraukos
                </h4>

                <div class="row">

                    @forelse($car->images as $image)

                        <div class="col-md-3 mb-4">

                            <img src="{{ asset('storage/' . $image->image) }}"
                                 class="img-fluid rounded shadow-sm">

                            {{-- Ištrynimo forma --}}
                            <form action="{{ route('car-images.destroy', $image->id) }}"
                                  method="POST"
                                  class="mt-2">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm w-100">
                                    Ištrinti
                                </button>

                            </form>

                        </div>

                    @empty

                        <p>
                            Nuotraukų nėra.
                        </p>

                    @endforelse

                </div>

            </div>

            {{-- PRIDĖTI NAUJAS NUOTRAUKAS --}}
            <div class="mb-4">

                <label class="form-label">
                    Pridėti naujas nuotraukas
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

            {{-- MYGTUKAI --}}
            <div class="d-flex gap-2">

                <button type="submit"
                        class="btn btn-success">
                    Atnaujinti
                </button>

                <a href="{{ route('cars.index') }}"
                   class="btn btn-secondary">
                    Grįžti
                </a>

            </div>

        </form>

    </div>

@endsection
