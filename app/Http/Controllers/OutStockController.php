<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductStockRequest;
use App\Models\Brand;
use App\Models\ProductOutStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OutStockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stock = (new ProductOutStock())->getTable();
        $brand = (new Brand())->getTable();

        $listdata = DB::table($stock, 'stock')

            ->join($brand . ' as brand', 'brand.brand_id', 'stock.brand_id')
            ->select('stock.*', 'brand.name as brand_name')
            ->get();

        return view('out_stock.index', compact('listdata'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::get();
        return view('out_stock.create', compact('brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductStockRequest $request)
    {
        try {

            $stock = new ProductOutStock();
            $stock->brand_id = $request->get('type');
            $stock->quantity = $request->get('quantity');
            $stock->save();

            return redirect()->route('avilable_stock.index')->with('success_msg', 'Created Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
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
