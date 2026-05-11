<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand' => 'required|min:2|max:30',
            'model' => 'required|min:2|max:30',

            // Lietuviškas numeris pvz ABC123
            'plate_number' => [
                'required',
                'regex:/^[A-Z]{3}[0-9]{3}$/'
            ],

            // VIN numeris
            'vin' => 'required|size:17',

            // Metai
            'year' => 'required|integer|min:1900|max:' . date('Y'),

            // Rida
            'mileage' => 'required|integer|min:0',

            // Kaina
            'price' => 'required|numeric|min:1'
        ];
    }

    public function messages(): array
    {
        return [
            'brand.required' => 'Automobilio markė yra privaloma.',
            'brand.min' => 'Markė turi būti bent iš 2 simbolių.',

            'model.required' => 'Automobilio modelis yra privalomas.',

            'plate_number.required' => 'Valstybinis numeris yra privalomas.',
            'plate_number.regex' => 'Neteisingas valstybinio numerio formatas. Pvz.: ABC123',

            'vin.required' => 'VIN numeris yra privalomas.',
            'vin.size' => 'VIN numeris turi būti sudarytas iš 17 simbolių.',

            'year.required' => 'Pagaminimo metai yra privalomi.',
            'year.integer' => 'Metai turi būti skaičius.',
            'year.min' => 'Metai negali būti mažesni nei 1900.',
            'year.max' => 'Negalima įvesti ateities metų.',

            'mileage.required' => 'Rida yra privaloma.',
            'mileage.integer' => 'Rida turi būti skaičius.',
            'mileage.min' => 'Rida negali būti neigiama.',

            'price.required' => 'Kaina yra privaloma.',
            'price.numeric' => 'Kaina turi būti skaičius.',
            'price.min' => 'Kaina turi būti didesnė už 0.'
        ];
    }
    
    public function store(CarRequest $request)
    {
        Car::create($request->validated());

        return redirect()->back()->with('success', 'Automobilis sėkmingai pridėtas');
    }
}
