<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContractController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contracts = auth()->user()->contracts()->with('services')->get();

        return response()->json($contracts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'sometimes|string|in:active,suspended,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Verificar límite de contratos por usuario (máximo 1)
            $userContractsCount = auth()->user()->contracts()->count();

            if ($userContractsCount >= 1) {
                return response()->json([
                    'message' => 'Contract limit exceeded',
                    'error' => 'Solo puedes tener un contrato activo'
                ], 400);
            }

            // Generar número de contrato aleatorio y único
            $attempts = 0;
            do {
                $contractNumber = 'CT' . strtoupper(bin2hex(random_bytes(4)));
                $attempts++;
                if ($attempts > 10) {
                    throw new \Exception('Unable to generate unique contract number');
                }
            } while (Contract::where('contract_number', $contractNumber)->exists());

            $contract = Contract::create([
                'user_id' => auth()->id(),
                'contract_number' => $contractNumber,
                'start_date' => now()->toDateString(), // Fecha automática del día actual
                'status' => $request->status ?? 'active',
            ]);

            return response()->json([
                'message' => 'Contract created successfully',
                'contract' => $contract
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Contract creation failed',
                'error' => 'Unable to create contract'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contract = auth()->user()->contracts()->with('services')->find($id);
        
        if (!$contract) {
            return response()->json(['error' => 'Contract not found or access denied'], 404);
        }
        
        return response()->json($contract);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $contract = auth()->user()->contracts()->find($id);
        
        if (!$contract) {
            return response()->json([
                'message' => 'Contract not found',
                'error' => 'Contract not found or access denied'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'sometimes|string|in:active,suspended,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Solo permitir actualizar el status (la fecha no se puede cambiar)
            $updateData = $request->only(['status']);
            
            $contract->update($updateData);

            return response()->json([
                'message' => 'Contract updated successfully',
                'contract' => $contract->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Contract update failed',
                'error' => 'Unable to update contract'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contract = auth()->user()->contracts()->find($id);
        
        if (!$contract) {
            return response()->json([
                'message' => 'Contract not found',
                'error' => 'Contract not found or access denied'
            ], 404);
        }
        
        try {
            // Verificar si el contrato tiene servicios activos
            if ($contract->services()->count() > 0) {
                return response()->json([
                    'message' => 'Cannot delete contract',
                    'error' => 'Contract has active services. Please remove all services first.'
                ], 400);
            }

            $contract->delete();

            return response()->json([
                'message' => 'Contract deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Contract deletion failed',
                'error' => 'Unable to delete contract'
            ], 500);
        }
    }

    /**
     * Update contract status (Admin only)
     */
    public function updateStatus(Request $request, string $id)
    {
        // Verificar que el usuario sea admin
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized',
                'error' => 'Only admins can update contract status'
            ], 403);
        }

        $contract = Contract::find($id);
        
        if (!$contract) {
            return response()->json([
                'message' => 'Contract not found',
                'error' => 'Contract not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:active,inactive,suspended,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $contract->update(['status' => $request->status]);

            return response()->json([
                'message' => 'Contract status updated successfully',
                'contract' => $contract->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Status update failed',
                'error' => 'Unable to update contract status'
            ], 500);
        }
    }

    /**
     * Search contract by contract number (Admin only)
     */
    public function searchByContractNumber(string $contractNumber)
    {
        \Log::info('Search contract request', ['contract_number' => $contractNumber, 'user' => auth()->user()->email]);
        
        // Verificar que el usuario sea admin
        if (auth()->user()->role !== 'admin') {
            \Log::warning('Unauthorized search attempt', ['user' => auth()->user()->email]);
            return response()->json([
                'message' => 'Unauthorized',
                'error' => 'Only admins can search contracts'
            ], 403);
        }

        // Buscar el contrato (case-insensitive)
        $contract = Contract::with(['services', 'user'])
            ->whereRaw('UPPER(contract_number) = ?', [strtoupper($contractNumber)])
            ->first();
        
        \Log::info('Search result', ['found' => $contract ? 'yes' : 'no', 'contract_number' => $contractNumber]);
        
        if (!$contract) {
            return response()->json(null, 404);
        }

        // Retornar el usuario con su contrato y servicios
        $user = $contract->user;
        
        $result = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'contracts' => [
                [
                    'id' => $contract->id,
                    'contract_number' => $contract->contract_number,
                    'start_date' => $contract->start_date,
                    'status' => $contract->status,
                    'services' => $contract->services->map(function($service) {
                        return [
                            'id' => $service->id,
                            'service_code' => $service->service_code,
                            'plan_name' => $service->plan_name,
                            'price' => $service->price,
                            'mbps' => $service->mbps,
                            'status' => $service->status,
                        ];
                    })
                ]
            ]
        ];

        \Log::info('Returning user data', ['user_id' => $user->id]);

        return response()->json($result);
    }

    /**
     * Delete contract (Admin only)
     */
    public function adminDestroy(string $id)
    {
        // Verificar que el usuario sea admin
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized',
                'error' => 'Only admins can delete contracts'
            ], 403);
        }

        $contract = Contract::find($id);
        
        if (!$contract) {
            return response()->json([
                'message' => 'Contract not found',
                'error' => 'Contract not found'
            ], 404);
        }

        try {
            // Verificar si el contrato tiene servicios activos
            if ($contract->services()->count() > 0) {
                return response()->json([
                    'message' => 'Cannot delete contract',
                    'error' => 'Contract has active services. Please remove all services first.'
                ], 400);
            }

            $contract->delete();

            return response()->json([
                'message' => 'Contract deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Contract deletion failed',
                'error' => 'Unable to delete contract'
            ], 500);
        }
    }
}
