<?php

namespace App\Http\Controllers;

use App\Models\CarImage;
use Illuminate\Support\Facades\Storage;

class CarImageController extends Controller
{
    public function destroy(CarImage $carImage)
    {
        Storage::disk('public')->delete($carImage->image);

        $carImage->delete();

        return back()->with('success', 'Nuotrauka ištrinta');
    }
}
