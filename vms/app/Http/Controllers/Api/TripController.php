<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trip;

class TripController extends Controller
{


    // Get all trips OR filter by search/status
    public function index(Request $request)
    {
        $query = Trip::query();

        //  Search by trip_id, vehicle, driver, or passengers
        if ($request->has('trip_id')) {
            $query->where('trip_id', 'like', '%' . $request->trip_id . '%');
        }

        if ($request->has('vehicle')) {
            $query->where('vehicle', 'like', '%' . $request->vehicle . '%');
        }

        if ($request->has('driver')) {
            $query->where('driver', 'like', '%' . $request->driver . '%');
        }

        if ($request->has('passenger')) {
            $query->where('passengers', 'like', '%' . $request->passenger . '%');
        }

        // Filter by status (Active, Completed, Cancelled)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $trips = $query->get();

        return response()->json($trips, 200);
    }

    // Store new trip
    public function store(Request $request)
    {
        $validated = $request->validate([
            'trip_id' => 'required|unique:trips,trip_id',
            'status' => 'required',
            'vehicle' => 'required',
            'driver' => 'required',
            'purpose' => 'required',
            'destination' => 'required',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date',
            'mileage' => 'nullable|integer',
            'approved_by' => 'nullable|string',
            'approved_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'trip_progress' => 'nullable|string',
            'passengers' => 'nullable|string', // or JSON
        ]);

        $trip = Trip::create($validated);

        return response()->json($trip, 201);
    }

    // Show specific trip
    public function show($id)
    {
        $trip = Trip::find($id);

        if (!$trip) {
            return response()->json(['message' => 'Trip not found'], 404);
        }

        return response()->json($trip, 200);
    }

    // Update trip
public function update(Request $request, $trip_id)
{
    $trip = Trip::where('trip_id', $trip_id)->first();

    if (!$trip) {
        return response()->json(['message' => 'Trip not found'], 404);
    }

    $trip->update($request->all());

    return response()->json($trip, 200);
}

// Delete trip
public function destroy($trip_id)
{
    $trip = Trip::where('trip_id', $trip_id)->first();

    if (!$trip) {
        return response()->json(['message' => 'Trip not found'], 404);
    }

    $trip->delete();

    return response()->json(['message' => 'Trip deleted successfully'], 200);
}

}





