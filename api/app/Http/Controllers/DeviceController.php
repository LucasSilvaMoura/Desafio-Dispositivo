<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeviceController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'purchase_date' => 'required|date|before_or_equal:today',
            'in_use' => 'boolean',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['in_use'] = $validated['in_use'] ?? false;
        $validated['created_at'] = now();
        $validated['updated_at'] = now();

        $deviceId = DB::table('devices')->insertGetId($validated);
        $device = DB::table('devices')->where('id', $deviceId)->first();

        return response()->json($device, 201);
    }

    public function index(Request $request)
    {
        $perPage = 10;
        $page = $request->input('page', 1);
        $offset = ($page - 1) * $perPage;

        $query = DB::table('devices')
            ->where('user_id', auth()->id())
            ->whereNull('deleted_at');

        if ($request->has('location') && $request->location != '') {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->has('in_use') && $request->in_use !== null) {
            $query->where('in_use', $request->boolean('in_use'));
        }

        if ($request->has('purchase_date_from')) {
            $query->where('purchase_date', '>=', $request->purchase_date_from);
        }
        if ($request->has('purchase_date_to')) {
            $query->where('purchase_date', '<=', $request->purchase_date_to);
        }

        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        
        $allowedSorts = ['name', 'location', 'purchase_date', 'in_use', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $total = $query->count();
        $devices = $query->offset($offset)->limit($perPage)->get();

        return response()->json([
            'data' => $devices,
            'current_page' => (int) $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
        ]);
    }

    public function update(Request $request, $id)
    {
        $device = DB::table('devices')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->whereNull('deleted_at')
            ->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'string|max:255',
            'location' => 'string|max:255',
            'purchase_date' => 'date|before_or_equal:today',
            'in_use' => 'boolean',
        ]);

        $validated['updated_at'] = now();

        DB::table('devices')->where('id', $id)->update($validated);
        $updatedDevice = DB::table('devices')->where('id', $id)->first();

        return response()->json($updatedDevice);
    }

    public function destroy($id)
    {
        $device = DB::table('devices')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->whereNull('deleted_at')
            ->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        DB::table('devices')->where('id', $id)->update(['deleted_at' => now()]);

        return response()->json(null, 204);
    }

    public function toggleUse($id)
    {
        $device = DB::table('devices')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->whereNull('deleted_at')
            ->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        $newStatus = $device->in_use == 1 ? 0 : 1;

        DB::table('devices')
            ->where('id', $id)
            ->update([
                'in_use' => $newStatus,
                'updated_at' => now()
            ]);

        $updatedDevice = DB::table('devices')->where('id', $id)->first();

        return response()->json([
            'id' => $updatedDevice->id,
            'name' => $updatedDevice->name,
            'location' => $updatedDevice->location,
            'purchase_date' => $updatedDevice->purchase_date,
            'in_use' => (bool)$updatedDevice->in_use,
            'user_id' => $updatedDevice->user_id,
            'created_at' => $updatedDevice->created_at,
            'updated_at' => $updatedDevice->updated_at,
        ]);
    }
}