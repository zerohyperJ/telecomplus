<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $contracts = auth()->user()->contracts()->with('services')->get();
        
        return view('dashboard', compact('contracts'));
    }
    
    public function storeContract(Request $request)
    {
        $request->validate([
            'status' => 'sometimes|string|in:active,suspended,cancelled',
        ]);
        
        // Verificar límite de contratos
        if (auth()->user()->contracts()->count() >= 5) {
            return back()->with('error', 'Máximo 5 contratos permitidos');
        }
        
        // Generar número de contrato único
        do {
            $contractNumber = 'CT' . strtoupper(bin2hex(random_bytes(4)));
        } while (Contract::where('contract_number', $contractNumber)->exists());
        
        Contract::create([
            'user_id' => auth()->id(),
            'contract_number' => $contractNumber,
            'start_date' => now()->toDateString(),
            'status' => $request->status ?? 'active',
        ]);
        
        return redirect()->route('web.dashboard')->with('success', 'Contrato creado exitosamente');
    }
    
    public function storeService(Request $request)
    {
        $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'type' => 'required|in:internet,tv',
            'plan_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'mbps' => 'nullable|integer|min:1',
            'phone_line' => 'nullable|boolean',
        ]);
        
        // Verificar que el contrato pertenezca al usuario
        $contract = Contract::where('id', $request->contract_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        
        Service::create([
            'contract_id' => $request->contract_id,
            'type' => $request->type,
            'plan_name' => $request->plan_name,
            'price' => $request->price,
            'mbps' => $request->mbps,
            'phone_line' => $request->phone_line ? true : false,
        ]);
        
        return redirect()->route('web.dashboard')->with('success', 'Servicio creado exitosamente');
    }
}
