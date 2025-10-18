<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Maintenance;

class MaintenanceController extends Controller
{
    // List all maintenances
    public function index()
    {
        return response()->json(Maintenance::with(['vehicle', 'assignedUser'])->get());
    }

    // Store new maintenance (Admin only)
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'maintenance_type' => 'required|string',
            'due_date' => 'required|date',
            'priority' => 'required|in:Low,Medium,High',
            'assigned_to' => 'required|exists:users,id',
            'additional_notes' => 'nullable|string',
        ]);

        $maintenance = Maintenance::create($validated);

        return response()->json(['message' => 'Maintenance scheduled successfully', 'data' => $maintenance], 201);
    }

    // Update maintenance (Admin only)
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $maintenance = Maintenance::findOrFail($id);

        $validated = $request->validate([
            'maintenance_type' => 'sometimes|string',
            'due_date' => 'sometimes|date',
            'priority' => 'sometimes|in:Low,Medium,High',
            'assigned_to' => 'sometimes|exists:users,id',
            'status' => 'sometimes|in:Scheduled,Overdue,Completed',
            'additional_notes' => 'nullable|string',
        ]);

        $maintenance->update($validated);

        return response()->json(['message' => 'Maintenance updated successfully', 'data' => $maintenance]);
    }

    // Delete maintenance (Admin only)
    public function destroy($id)
    {
        $this->authorizeAdmin();

        $maintenance = Maintenance::findOrFail($id);
        $maintenance->delete();

        return response()->json(['message' => 'Maintenance deleted successfully']);
    }

    private function authorizeAdmin()
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Unauthorized. Admin access only.');
    }
}
}