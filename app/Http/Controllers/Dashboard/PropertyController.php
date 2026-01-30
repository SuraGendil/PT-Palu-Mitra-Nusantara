<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    private $baseUrl = 'dashboard/properties';

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $properties = Property::all();

        return view('dashboard/table-properties', compact('properties'));
    }

    /**
     * Validate the data from request.
     */
    public function validateData($request)
    {
        return $request->validate([
            'name' => 'required|max:255',
            'image_dir' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'location' => 'required|max:255',
            'description' => 'required|max:255',
            'price' => 'required|integer',
            'road' => 'required|max:255',
            'sertifikat' => 'required|in:SHM,HGB,SHP,SHMRS,Girik,AJB,Tanah Wakaf,HGU,HPL,SIPPT',
            'type' => 'required|in:21-24,36,45,54,60,70,90,120,140-200,+200',
            'LT' => 'required|numeric',
            'LB' => 'required|numeric',
            'bed' => 'required|integer',
            'bathroom' => 'required|integer',
            'transportasi' => 'required|max:255',
            'rumah_makan' => 'required|max:255',
            'rumah_sakit' => 'required|max:255',
            'pendidikan' => 'required|max:255',
            'lain_lain' => 'required|max:255',
        ]) + [
            'status' => 'available'
        ];
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard/table-properties-form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming data
        $validatedData = $this->validateData($request);

        // If an image is uploaded
        if ($request->hasFile('image_dir')) {


            // Store the image with the original file name
            $imagePath = $request->file('image_dir')->store('assets/images/properties');

            // Save the image path to the database
            $validatedData['image_dir'] = $imagePath;
        }

        Property::create($validatedData);

        return redirect($this->baseUrl)->with('success', 'Property successfully added');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $properties = Property::find($id);

        return view('property/property', compact('properties'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        return view('dashboard/table-properties-form', compact('property'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Property $property)
    {
        $validatedData = $this->validateData($request);
        if ($request->hasFile('image_dir')) {
            Storage::delete($request->image_dir);
            $imagePath = $request->file('image_dir')->store('assets/images/properties');
            $validatedData['image_dir'] = $imagePath;
        }

        $property->update($validatedData);

        return redirect($this->baseUrl)->with('success', 'Property successfully updated');
    }

    public function destroy(Property $property)
    {
        Storage::delete($property->image_dir);
        $property->delete();

        return redirect($this->baseUrl)->with('success', 'Property successfully deleted');
    }

    public function Orderstore(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'order_datetime' => 'required|date',
            'payment_method' => 'required|string',
            'negotiation' => 'required|string|max:255',
        ]);

        $order = new PropertyOrder;
        $order->property_id = $id;
        $order->customer_name = $request->customer_name;
        $order->order_datetime = $request->order_datetime;
        $order->payment_method = $request->payment_method;
        $order->negotiation = $request->negotiation;
        $order->save();

        return redirect()->back()->with('success', 'Order has been placed successfully!');
    }
}
