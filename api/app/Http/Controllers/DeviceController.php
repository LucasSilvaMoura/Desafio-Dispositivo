<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeviceController extends Controller
{
    // Criar novo dispositivo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'purchase_date' => 'required|date',
            'in_use' => 'boolean',
            'user_id' => 'required|exists:users,id',
        ]);

        // Garantir que in_use tenha um valor padrão
        $validated['in_use'] = $validated['in_use'] ?? false;
        $validated['created_at'] = now();
        $validated['updated_at'] = now();

        $deviceId = DB::table('devices')->insertGetId($validated);

        $device = DB::table('devices')->where('id', $deviceId)->first();

        return response()->json($device, 201);
    }

    // Listar dispositivos paginados
    public function index(Request $request)
    {
        $perPage = 10;
        $page = $request->input('page', 1);
        $offset = ($page - 1) * $perPage;

        // Buscar apenas registros não deletados (soft delete)
        $devices = DB::table('devices')
            ->whereNull('deleted_at')
            ->offset($offset)
            ->limit($perPage)
            ->get();
 
        $total = DB::table('devices')
            ->whereNull('deleted_at')
            ->count();

        $response = [
            'data' => $devices,
            'current_page' => (int) $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
        ];

        return response()->json($response);
    }

    // Atualizar dispositivo
    public function update(Request $request, $id)
    {
        // Verificar se o dispositivo existe e não está deletado
        $device = DB::table('devices')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'string|max:255',
            'location' => 'string|max:255',
            'purchase_date' => 'date',
            'in_use' => 'boolean',
            'user_id' => 'exists:users,id',
        ]);

        $validated['updated_at'] = now();

        DB::table('devices')
            ->where('id', $id)
            ->update($validated);

        $updatedDevice = DB::table('devices')->where('id', $id)->first();

        return response()->json($updatedDevice);
    }

    // Soft delete do dispositivo
    public function destroy($id)
    {
        $device = DB::table('devices')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        DB::table('devices')
            ->where('id', $id)
            ->update(['deleted_at' => now()]);

        return response()->json(null, 204);
    }

    // Marcar/desmarcar como em uso
    public function toggleUse($id)
    {
        $device = DB::table('devices')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        $newStatus = !$device->in_use;

        DB::table('devices')
            ->where('id', $id)
            ->update([
                'in_use' => $newStatus,
                'updated_at' => now()
            ]);

        $updatedDevice = DB::table('devices')->where('id', $id)->first();

        return response()->json($updatedDevice);
    }
}