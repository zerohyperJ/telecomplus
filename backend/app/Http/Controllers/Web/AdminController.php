<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Contract;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Verificar que sea admin
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('web.dashboard');
        }
        
        $stats = [
            'total_clients' => User::where('role', '!=', 'admin')
                ->whereHas('contracts')
                ->count(),
            'total_contracts' => Contract::count(),
            'total_services' => Service::count(),
            'active_contracts' => Contract::where('status', 'active')->count(),
        ];
        
        $clients = User::where('role', '!=', 'admin')
            ->whereHas('contracts')
            ->with(['contracts.services'])
            ->get();
        
        $services = Service::with(['contract.user'])->get();
        
        return view('admin', compact('stats', 'clients', 'services'));
    }

    public function search(Request $request)
    {
        // Verificar que sea admin
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('web.dashboard');
        }

        $contractNumber = $request->input('contract_number');
        $searchResult = null;

        if ($contractNumber) {
            $contract = Contract::with(['services', 'user'])
                ->whereRaw('UPPER(contract_number) = ?', [strtoupper($contractNumber)])
                ->first();
            
            if ($contract) {
                $searchResult = $contract->user;
                $searchResult->contracts = collect([$contract]);
            }
        }

        // Obtener datos normales para la vista
        $stats = [
            'total_clients' => User::where('role', '!=', 'admin')
                ->whereHas('contracts')
                ->count(),
            'total_contracts' => Contract::count(),
            'total_services' => Service::count(),
            'active_contracts' => Contract::where('status', 'active')->count(),
        ];
        
        $clients = User::where('role', '!=', 'admin')
            ->whereHas('contracts')
            ->with(['contracts.services'])
            ->get();
        
        $services = Service::with(['contract.user'])->get();
        
        return view('admin', compact('stats', 'clients', 'services', 'searchResult'));
    }
    
    public function updateService(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('web.dashboard');
        }
        
        $request->validate([
            'plan_name' => 'required|string|in:Básico,Familiar,Premium',
            'price' => 'required|numeric|min:0',
            'mbps' => 'required|integer|min:1',
        ]);
        
        $service = Service::findOrFail($id);
        $service->update([
            'plan_name' => $request->plan_name,
            'price' => $request->price,
            'mbps' => $request->mbps,
        ]);
        
        return redirect()->route('web.admin')->with('success', 'Servicio actualizado exitosamente');
    }
    
    public function destroyService($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('web.dashboard');
        }
        
        $service = Service::findOrFail($id);
        $service->delete();
        
        return redirect()->route('web.admin')->with('success', 'Servicio eliminado exitosamente');
    }

    public function storeService(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('web.dashboard');
        }

        $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'plan_name' => 'required|string|in:Básico,Familiar,Premium',
            'price' => 'required|numeric|min:0',
            'mbps' => 'required|integer|min:1',
        ]);

        // Verificar que el contrato no tenga ya un servicio
        $contract = Contract::findOrFail($request->contract_id);
        if ($contract->services()->count() > 0) {
            return redirect()->route('web.admin')->with('error', 'El contrato ya tiene un servicio asignado');
        }

        // Generar código de servicio único
        $serviceCode = 'SRV' . strtoupper(substr(md5(uniqid()), 0, 8));

        Service::create([
            'contract_id' => $request->contract_id,
            'service_code' => $serviceCode,
            'type' => 'internet',
            'plan_name' => $request->plan_name,
            'price' => $request->price,
            'mbps' => $request->mbps,
            'status' => 'active',
        ]);

        return redirect()->route('web.admin')->with('success', 'Servicio creado exitosamente');
    }

    public function updateServiceStatus(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('web.dashboard');
        }

        $request->validate([
            'status' => 'required|string|in:active,suspended',
        ]);

        $service = Service::findOrFail($id);
        $service->update(['status' => $request->status]);

        return redirect()->route('web.admin')->with('success', 'Estado del servicio actualizado exitosamente');
    }

    public function updateContractStatus(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('web.dashboard');
        }

        $request->validate([
            'status' => 'required|string|in:active,inactive',
        ]);

        $contract = Contract::findOrFail($id);
        $contract->update(['status' => $request->status]);

        return redirect()->route('web.admin')->with('success', 'Estado del contrato actualizado exitosamente');
    }

    public function destroyContract($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('web.dashboard');
        }

        $contract = Contract::findOrFail($id);

        // Verificar si tiene servicios
        if ($contract->services()->count() > 0) {
            return redirect()->route('web.admin')->with('error', 'No se puede eliminar un contrato con servicios activos');
        }

        $contract->delete();

        return redirect()->route('web.admin')->with('success', 'Contrato eliminado exitosamente');
    }
}
