<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\ProductOutStock;
use App\Models\ProductStock;
use Illuminate\Http\Request;

class AvilableStockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brandIds = array_unique(
            array_merge(
                ProductStock::pluck('brand_id')->toArray(),
                ProductOutStock::pluck('brand_id')->toArray()
            )
        );

        $currentStats = [];

        foreach ($brandIds as $brandId) {
            $totalStockQuantity = ProductStock::where('brand_id', $brandId)->sum('quantity');
            $totalOutOfStockQuantity = ProductOutStock::where('brand_id', $brandId)->sum('quantity');
            $totalStockQuantities[$brandId] = $totalStockQuantity - $totalOutOfStockQuantity;

            $brand = Brand::find($brandId);
            if ($brand) {
                $brandName = $brand->name;
                $brandImage = $brand->image;

                $currentStats[] = [
                    'name' => $brandName,
                    'image' => $brandImage,
                    'quantity' => $totalStockQuantity - $totalOutOfStockQuantity
                ];
            }
        }

        return view('avilable_stock.index', compact('currentStats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
