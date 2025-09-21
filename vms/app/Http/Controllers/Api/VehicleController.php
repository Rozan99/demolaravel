<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehicleController extends Controller
{

//     public function __construct()
// {
//     $this->middleware('admin')->only(['store', 'update', 'destroy','searchByStatus']); 
//     // Only these methods require admin access
// }

    // Get all vehicles
    public function index()
    {
        return response()->json(Vehicle::all(), 200);
    }

    // Add a new vehicle
    public function store(Request $request)
    {
        $validated = $request->validate([
            'number_plate' => 'required|string|unique:vehicles,number_plate',
            'model' => 'required|string',
            'department' => 'required|string',
            'fuel_type' => 'required|string',
            'status' => 'required|in:active,inactive,under_maintenance',
            'last_service_date' => 'required|date',
            'next_servicing_date' => 'required|date',
            'insurance_expiry_date' => 'required|date',
            'current_odometer_reading' => 'required|integer',
            'tax_expiry_date' => 'required|date',
            'annual_tax_amount' => 'required|integer',
            'bluebook_renewal_date' => 'required|date',
            'bluebook_number' => 'required|string',
            'last_pollution_test_date' => 'required|date',
            'pollution_certification_number' => 'required|string',
            'pollution_certification_expiry' => 'required|date',
        ]);

        $vehicle = Vehicle::create($validated);
        return response()->json($vehicle, 201);
    }

    // Get a single vehicle
    public function show($number_plate)
{
    $vehicle = Vehicle::where('number_plate', $number_plate)->firstOrFail();

    return response()->json($vehicle, 200);
}


    // Update a vehicle
    public function update(Request $request, $number_plate)
{
    $vehicle = Vehicle::where('number_plate', $number_plate)->firstOrFail();

    $validated = $request->validate([
        'number_plate' => 'sometimes|string|unique:vehicles,number_plate,' . $vehicle->id,
        'model' => 'sometimes|string',
        'department' => 'sometimes|string',
        'fuel_type' => 'sometimes|string',
        'status' => 'sometimes|in:active,inactive,under_maintenance',
        'last_service_date' => 'sometimes|date',
        'next_servicing_date' => 'sometimes|date',
        'insurance_expiry_date' => 'sometimes|date',
        'current_odometer_reading' => 'sometimes|integer',
        'tax_expiry_date' => 'sometimes|date',
        'annual_tax_amount' => 'sometimes|integer',
        'bluebook_renewal_date' => 'sometimes|date',
        'bluebook_number' => 'sometimes|string',
        'last_pollution_test_date' => 'sometimes|date',
        'pollution_certification_number' => 'sometimes|string',
        'pollution_certification_expiry' => 'sometimes|date',
    ]);

    $vehicle->update($validated);

    return response()->json([
        'message' => 'Vehicle updated successfully',
        'vehicle' => $vehicle
    ], 200);
}


    // Delete a vehicle
    public function destroy($number_plate)
{
    $vehicle = Vehicle::where('number_plate', $number_plate)->firstOrFail();
    $vehicle->delete();

    return response()->json(['message' => 'Vehicle deleted successfully'], 200);
}




public function searchByStatus(Request $request)
{
    $request->validate([
        'status' => 'required|in:active,inactive,under_maintenance'
    ]);

    $vehicles = Vehicle::where('status', $request->status)->get();

    return response()->json([
        'message' => 'Vehicles fetched successfully',
        'vehicles' => $vehicles
    ], 200);
}
}
