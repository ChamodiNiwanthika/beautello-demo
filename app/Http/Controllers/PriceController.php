<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use Illuminate\Http\Request;
use App\Models\TreatmentCategory;

class PriceController extends Controller
{
    public function getPrice(Request $request)
    {
        $categoryId = $request->input('treatment_id');
        $price = Treatment::where('treatment_id', $categoryId)->value('price');
        return response()->json(['price' => $price]);
    }
}
