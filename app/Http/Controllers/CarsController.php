<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use Illuminate\Http\Request;

class CarsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Cars::all();
        return view('cars', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      // Validate the request data
        $validatedData = $request->validate([
            'nama_cars' => 'required|string',
            'harga_cars' => 'required|numeric',
            'km_cars' => 'required|integer',
            'tahun_cars' => 'required|integer',
            'gambar_cars' => 'image|mimes:jpeg,png,jpg,gif',
        ]);
        if ($request->hasFile('mobil_images')) {
            $path = $request->file('mobil_images')->store('mobil_images', 'public');
            $validatedData['mobil_images'] = $path;
        }

        Cars::create($validatedData);
        return redirect('cars');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cars = Cars::findOrFail($id);
        return view('cars.show', compact('cars'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    { 
        $cars = Cars::findOrFail($id);
        return view('cars.edit', compact('cars'));  
     }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $cars = Cars::findOrFail($id);

        // Validate the request data
        $validatedData = $request->validate([
           'nama_cars' => 'required|string',
           'harga_cars' => 'required|numeric',
           'km_cars' => 'required|integer',
           'tahun_cars' => 'required|integer',
           'gambar_cars' => 'image|mimes:jpeg,png,jpg,gif',
       ]);

       $cars = Cars::findOrFail($id);
       if ($request->hasFile('mobil_images')) {
           $path = $request->file('mobil_images')->store('mobil_images', 'public');
           $validatedData['mobil_images'] = $path;
       }

       $cars->update($validatedData);
       return redirect('/cars');
       }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cars = Cars::findOrFail($id);
        $cars->delete();
        return redirect('cars')->with('success', 'Cars deleted successfully');
    }
}
