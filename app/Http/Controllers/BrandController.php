<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandStoreRequest;
use App\Http\Requests\BrandUpdateRequest;
use App\Models\Brand;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $brand = (new Brand())->getTable();
        $listdata = DB::table($brand, 'brand')
            ->get();
        return view('brand.index', compact('listdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BrandStoreRequest $request)
    {
        try {

            $brand = new Brand();
            $brand->name = $request->get('name');
            if ($request->hasFile('image')) {
                $brand->image = Storage::disk('public')->putFile('brand', $request->file('image'));
            }
            $brand->save();

            return redirect()->route('brand.index')->with('success_msg', 'Created Successfully');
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
    public function edit(string $brand_id)
    {
        $data = Brand::find($brand_id);
        return view('brand.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BrandUpdateRequest $request, string $brand_id)
    {
        try {
            $brand = Brand::find($brand_id);
            $brand->name = $request->get('name');
            if ($request->hasFile('image')) {
                $brand->image = Storage::disk('public')->putFile('brand', $request->file('image'));
            }
            $brand->save();

            return redirect()->route('brand.index')->with('success_msg', 'Created Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $brand_id)
    {
        try {
            $brand = Brand::find($brand_id);
            $brand->delete();

            return redirect()->route('brand.index')->with('success_msg', 'Deleted Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
