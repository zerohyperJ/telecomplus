<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    public function index()
    {
        $services = auth()->user()->contracts()->with('services')->get()->pluck('services')->flatten();

        return response()->json($services);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'contract_id' => 'required|exists:contracts,id',
            'plan_name' => 'required|string|in:Básico,Familiar,Premium',
            'price' => 'required|numeric|min:0',
            'mbps' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Asegurar que el contrato pertenece al usuario autenticado
            $contract = Contract::where('id', $request->contract_id)
                ->where('user_id', auth()->id())
                ->first();

            if (!$contract) {
                return response()->json([
                    'message' => 'Contract not found',
                    'error' => 'Contract not found or does not belong to user'
                ], 404);
            }

            // Verificar si el contrato ya tiene un servicio (límite 1 por contrato)
            if ($contract->services()->count() > 0) {
                return response()->json([
                    'message' => 'Service limit exceeded',
                    'error' => 'This contract already has a service'
                ], 400);
            }

            $service = Service::create($request->only(['contract_id', 'plan_name', 'price', 'mbps']));

            return response()->json([
                'message' => 'Service created successfully',
                'service' => $service
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Service creation failed',
                'error' => 'Unable to create service'
            ], 500);
        }
    }

    public function show($id)
    {
        $service = Service::whereHas('contract', function($query) {
            $query->where('user_id', auth()->id());
        })->find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'error' => 'Service not found or access denied'
            ], 404);
        }

        return response()->json($service);
    }

    public function update(Request $request, $id)
    {
        $service = Service::whereHas('contract', function($query) {
            $query->where('user_id', auth()->id());
        })->find($id);

        if (!$service) {
            return response()->json(['error' => 'Service not found or access denied'], 404);
        }

        $validator = Validator::make($request->all(), [
            'plan_name' => 'sometimes|string|in:Básico,Familiar,Premium',
            'price' => 'sometimes|numeric|min:0',
            'mbps' => 'sometimes|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $service->update($request->only(['plan_name', 'price', 'mbps']));

            return response()->json([
                'message' => 'Service updated successfully',
                'service' => $service->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Service update failed',
                'error' => 'Unable to update service'
            ], 500);
        }
    }

    public function destroy($id)
    {
        $service = Service::whereHas('contract', function($query) {
            $query->where('user_id', auth()->id());
        })->find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'error' => 'Service not found or access denied'
            ], 404);
        }

        try {
            $service->delete();

            return response()->json([
                'message' => 'Service deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Service deletion failed',
                'error' => 'Unable to delete service'
            ], 500);
        }
    }

    public function getAllServices()
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized',
                'error' => 'Admin access required'
            ], 403);
        }

        $services = Service::with(['contract.user'])->get();

        return response()->json($services);
    }

    public function createService(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized', 'error' => 'Admin access required'], 403);
        }

        $validator = Validator::make($request->all(), [
            'contract_id' => 'required|exists:contracts,id',
            'plan_name' => 'required|string|in:Básico,Familiar,Premium',
            'price' => 'required|numeric|min:0',
            'mbps' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Verificar si el contrato ya tiene un servicio (límite 1 por contrato)
            $contract = Contract::find($request->contract_id);
            if ($contract->services()->count() > 0) {
                return response()->json([
                    'message' => 'Service limit exceeded',
                    'error' => 'This contract already has a service'
                ], 400);
            }

            $service = Service::create($request->only(['contract_id', 'plan_name', 'price', 'mbps']));

            return response()->json([
                'message' => 'Service created successfully',
                'service' => $service
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Service creation failed',
                'error' => 'Unable to create service'
            ], 500);
        }
    }

    public function adminUpdate(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized', 'error' => 'Admin access required'], 403);
        }

        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'error' => 'Service not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'plan_name' => 'sometimes|string|in:Básico,Familiar,Premium',
            'price' => 'sometimes|numeric|min:0',
            'mbps' => 'sometimes|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $service->update($request->only(['plan_name', 'price', 'mbps']));

            return response()->json([
                'message' => 'Service updated successfully',
                'service' => $service
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Service update failed',
                'error' => 'Unable to update service'
            ], 500);
        }
    }

    public function adminDestroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized',
                'error' => 'Admin access required'
            ], 403);
        }

        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'error' => 'Service not found'
            ], 404);
        }

        try {
            $service->delete();

            return response()->json([
                'message' => 'Service deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Service deletion failed',
                'error' => 'Unable to delete service'
            ], 500);
        }
    }

    public function updateServiceStatus(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized',
                'error' => 'Admin access required'
            ], 403);
        }

        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'error' => 'Service not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:active,suspended',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $service->update(['status' => $request->status]);

            return response()->json([
                'message' => 'Service status updated successfully',
                'service' => $service
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Status update failed',
                'error' => 'Unable to update service status'
            ], 500);
        }
    }
}
