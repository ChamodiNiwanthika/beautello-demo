<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdvertisementStoreRequest;
use App\Http\Requests\AdvertisementUpdateRequest;
use App\Models\Advertisement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $advertisement = (new Advertisement())->getTable();
        $listdata = DB::table($advertisement, 'advertisement')
            ->get();

        return view('advertisement.index', compact('listdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('advertisement.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdvertisementStoreRequest $request)
    {
        try {

            $advertisement = new Advertisement();
            $advertisement->title = $request->get('title');
            $advertisement->expired_date = $request->get('expired_date');
            $advertisement->admin_id = auth()->user()->id;
            if ($request->hasFile('image')) {
                $advertisement->image = Storage::disk('public')->putFile('ads', $request->file('image'));
            }
            $advertisement->save();

            return redirect()->route('advertisement.index')->with('success_msg', 'Created Successfully');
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
    public function edit(string $advertisement_id)
    {
        $data = Advertisement::find($advertisement_id);
        return view('advertisement.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(AdvertisementUpdateRequest $request, string $advertisement_id)
    {
        try {
            $advertisement = Advertisement::find($advertisement_id);
            $advertisement->title = $request->get('title');
            $advertisement->expired_date = $request->get('expired_date');
            if ($request->hasFile('image')) {
                $advertisement->image = Storage::disk('public')->putFile('ads', $request->file('image'));
            }
            $advertisement->save();

            return redirect()->route('advertisement.index')->with('success_msg', 'Updated Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $advertisement_id)
    {
        try {

            $advertisement = Advertisement::find($advertisement_id);
            $advertisement->delete();

            return redirect()->route('advertisement.index')->with('success_msg', 'Deleted Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
