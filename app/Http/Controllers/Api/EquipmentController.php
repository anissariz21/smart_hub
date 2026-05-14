<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipment = Equipment::latest()->paginate(15);
        return EquipmentResource::collection($equipment)
            ->additional(['success' => true]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|unique:equipment',
            'description' => 'nullable|string',
            'status'      => 'in:available,maintenance,retired',
            'quantity'    => 'required|integer|min:1',
            'location'    => 'nullable|string',
        ]);

        $data['available_qty'] = $data['quantity'];
        $equipment = Equipment::create($data);

        return (new EquipmentResource($equipment))
            ->additional(['success' => true, 'message' => 'Peralatan berhasil ditambahkan.'])
            ->response()->setStatusCode(201);
    }

    public function show(Equipment $equipment)
    {
        return (new EquipmentResource($equipment))
            ->additional(['success' => true]);
    }

    public function update(Request $request, Equipment $equipment)
    {
        $data = $request->validate([
            'name'     => 'sometimes|string|max:255',
            'status'   => 'sometimes|in:available,maintenance,retired',
            'location' => 'sometimes|nullable|string',
        ]);

        $equipment->update($data);

        return (new EquipmentResource($equipment))
            ->additional(['success' => true, 'message' => 'Peralatan berhasil diperbarui.']);
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return response()->json(['success' => true, 'message' => 'Peralatan berhasil dihapus.']);
    }
}