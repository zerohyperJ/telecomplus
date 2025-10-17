@extends('layouts.app')

@section('title', 'Admin - TelecomPlus S.A.S.')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-900">Panel de Administración</h1>
                <form action="{{ route('web.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-600 mb-2">Total Clientes</h3>
                <div class="text-2xl font-bold text-blue-600">{{ $stats['total_clients'] }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-600 mb-2">Total Contratos</h3>
                <div class="text-2xl font-bold text-green-600">{{ $stats['total_contracts'] }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-600 mb-2">Servicios Activos</h3>
                <div class="text-2xl font-bold text-purple-600">{{ $stats['total_services'] }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-600 mb-2">Contratos Activos</h3>
                <div class="text-2xl font-bold text-orange-600">{{ $stats['active_contracts'] }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold mb-4">Planes Disponibles</h3>
                    
                    <div class="space-y-4">
                        <div class="p-3 bg-purple-50 rounded-lg border-2 border-purple-200">
                            <div class="flex justify-between items-center mb-1">
                                <h4 class="font-semibold text-purple-900">Plan Básico</h4>
                                <span class="text-xl font-bold text-purple-600">$25</span>
                            </div>
                            <ul class="text-sm text-purple-700 mt-1">
                                <li>✓ 100 Mbps Internet</li>
                                <li>✓ TV Básica</li>
                            </ul>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-lg border-2 border-blue-200">
                            <div class="flex justify-between items-center mb-1">
                                <h4 class="font-semibold text-blue-900">Plan Familiar</h4>
                                <span class="text-xl font-bold text-blue-600">$40</span>
                            </div>
                            <ul class="text-sm text-blue-700 mt-1">
                                <li>✓ 250 Mbps Internet</li>
                                <li>✓ TV Premium</li>
                            </ul>
                        </div>
                        <div class="p-3 bg-amber-50 rounded-lg border-2 border-amber-200">
                            <div class="flex justify-between items-center mb-1">
                                <h4 class="font-semibold text-amber-900">Plan Premium</h4>
                                <span class="text-xl font-bold text-amber-600">$50</span>
                            </div>
                            <ul class="text-sm text-amber-700 mt-1">
                                <li>✓ 500 Mbps Internet</li>
                                <li>✓ TV Premium Plus</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Buscador de Contratos -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <h2 class="text-xl font-bold">Buscar Contrato</h2>
                        <p class="text-gray-600">Busca un contrato por su número (ej: CT2927697D)</p>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('web.admin.search') }}" method="GET" class="flex gap-2">
                            <input 
                                type="text" 
                                name="contract_number" 
                                placeholder="Ingresa el número de contrato..." 
                                value="{{ request('contract_number') }}"
                                class="flex-1 p-2 border rounded"
                                required
                            >
                            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                                Buscar
                            </button>
                            @if(request('contract_number'))
                            <a href="{{ route('web.admin') }}" class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50">
                                Limpiar
                            </a>
                            @endif
                        </form>

                        @if(isset($searchResult))
                            @if($searchResult)
                            <div class="mt-4 border rounded-lg p-4 bg-green-50 border-green-200">
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <h4 class="font-bold text-green-900">Contrato encontrado</h4>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Cliente:</span>
                                        <span class="font-medium">{{ $searchResult->name }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Email:</span>
                                        <span class="font-medium">{{ $searchResult->email }}</span>
                                    </div>
                                    @if($searchResult->contracts->count() > 0)
                                        @php $contract = $searchResult->contracts->first(); @endphp
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Número de contrato:</span>
                                            <span class="font-mono font-bold text-purple-600">{{ $contract->contract_number }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Fecha inicio:</span>
                                            <span class="font-medium">{{ \Carbon\Carbon::parse($contract->start_date)->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Estado:</span>
                                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $contract->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                                {{ $contract->status === 'active' ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </div>
                                        @if($contract->services->count() > 0)
                                            @php $service = $contract->services->first(); @endphp
                                            <div class="mt-3 pt-3 border-t border-green-200">
                                                <p class="text-sm font-medium text-gray-700 mb-2">Servicio:</p>
                                                <div class="bg-white p-2 rounded border border-green-200">
                                                    <div class="flex justify-between">
                                                        <div>
                                                            <div class="font-medium">{{ $service->plan_name }}</div>
                                                            <div class="text-xs text-blue-600">{{ $service->mbps }} Mbps</div>
                                                        </div>
                                                        <div class="text-right">
                                                            <div class="font-bold text-purple-600">${{ number_format($service->price, 2) }}</div>
                                                            <div class="text-xs text-gray-500">{{ $service->service_code }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            @else
                            <div class="mt-4 border rounded-lg p-4 bg-red-50 border-red-200">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    <p class="text-red-900 font-medium">No se encontró ningún contrato con ese número</p>
                                </div>
                            </div>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Clients Section -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <h2 class="text-xl font-bold">Clientes</h2>
                        <p class="text-gray-600">Lista de todos los clientes registrados</p>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($clients as $client)
                            <div class="border rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h4 class="font-semibold">{{ $client->name }}</h4>
                                        <p class="text-sm text-gray-600">{{ $client->email }}</p>
                                    </div>
                                    <span class="text-sm {{ $client->contracts->count() > 0 ? 'text-green-600 font-medium' : 'text-gray-500' }}">
                                        {{ $client->contracts->count() > 0 ? '1 Contrato' : 'Sin contrato' }}
                                    </span>
                                </div>
                                @if($client->contracts->count() > 0)
                                <div class="space-y-2">
                                    @foreach($client->contracts as $contract)
                                    <div class="bg-gray-50 p-3 rounded">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <div class="flex items-center justify-between mb-1">
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-medium text-slate-900">{{ $contract->contract_number }}</span>
                                                        <form action="{{ route('web.admin.contracts.status', $contract->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="{{ $contract->status === 'active' ? 'inactive' : 'active' }}">
                                                            <button type="submit" 
                                                                    class="text-xs px-2 py-0.5 rounded-full cursor-pointer transition-colors {{ $contract->status === 'active' ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                                                {{ $contract->status === 'active' ? 'Activo' : 'Inactivo' }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                    @if($contract->services->count() === 0)
                                                    <form action="{{ route('web.admin.contracts.destroy', $contract->id) }}" method="POST" 
                                                          onsubmit="return confirm('¿Estás seguro de eliminar este contrato?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                                            Eliminar Contrato
                                                        </button>
                                                    </form>
                                                    @endif
                                                </div>
                                                <div class="text-xs text-gray-500 mb-2">
                                                    Fecha inicio: {{ \Carbon\Carbon::parse($contract->start_date)->format('d/m/Y') }}
                                                </div>

                                                @if($contract->services->count() > 0)
                                                    @php $service = $contract->services->first(); @endphp
                                                    <div class="bg-white p-2.5 rounded border border-slate-200 mt-2">
                                                        <div class="flex items-center justify-between">
                                                            <div>
                                                                <div class="text-sm font-medium text-slate-900 mb-0.5">
                                                                    Plan {{ $service->plan_name }}
                                                                </div>
                                                                @if($service->mbps)
                                                                <div class="text-xs text-blue-600 font-medium">
                                                                    {{ $service->mbps }} Mbps Internet
                                                                </div>
                                                                @endif
                                                            </div>
                                                            <div class="text-right">
                                                                <div class="text-base font-bold text-purple-600">${{ number_format($service->price, 2) }}</div>
                                                                <div class="text-xs text-gray-500 font-mono">{{ $service->service_code }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="text-xs text-amber-600 bg-amber-50 p-2 rounded mt-2 font-medium">
                                                        ⚠️ Sin servicio asignado
                                                    </div>
                                                @endif
                                            </div>

                                            @if($contract->services->count() === 0)
                                            <button onclick="openAddServiceModal({{ $contract->id }}, '{{ $contract->contract_number }}')" 
                                                    class="px-3 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700 ml-2">
                                                Agregar Servicio
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <div class="text-sm text-gray-500 italic mt-2">Sin contratos</div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- All Services Section -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <h2 class="text-xl font-bold">Todos los Servicios</h2>
                        <p class="text-gray-600">Lista completa de servicios activos</p>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            @foreach($services as $service)
                            <div class="flex justify-between items-center p-3 border rounded-lg hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <span class="w-3 h-3 rounded-full {{ $service->status === 'active' ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium">{{ $service->plan_name }}</span>
                                            @if($service->service_code)
                                            <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded font-mono">
                                                {{ $service->service_code }}
                                            </span>
                                            @endif
                                            <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $service->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                                {{ $service->status === 'active' ? 'Activo' : 'Suspendido' }}
                                            </span>
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            {{ $service->contract->contract_number }} - {{ $service->contract->user->name }}
                                        </div>
                                        <div class="text-xs text-blue-600">{{ $service->mbps }} Mbps Internet + TV</div>
                                    </div>
                                </div>
                                <div class="text-right flex items-center space-x-2">
                                    <div>
                                        <div class="font-semibold">${{ number_format($service->price, 2) }}</div>
                                        <div class="text-xs text-gray-500">{{ $service->service_code }}</div>
                                    </div>
                                    <button onclick="openEditModal({{ $service->id }}, '{{ $service->plan_name }}', {{ $service->price }}, {{ $service->mbps }})" 
                                            class="px-3 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
                                        Editar
                                    </button>
                                    <form action="{{ route('web.admin.services.status', $service->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="{{ $service->status === 'active' ? 'suspended' : 'active' }}">
                                        <button type="submit" 
                                                class="px-3 py-1 {{ $service->status === 'active' ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white rounded text-sm">
                                            {{ $service->status === 'active' ? 'Suspender' : 'Activar' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('web.admin.services.destroy', $service->id) }}" method="POST" 
                                          onsubmit="return confirm('¿Estás seguro de eliminar este servicio?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-sm hover:bg-red-700">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Editar Servicio -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-xl font-bold mb-4">Editar Servicio</h3>
            
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Plan</label>
                        <select name="plan_name" id="edit_plan_name" required class="w-full p-2 border rounded">
                            <option value="Básico">Plan Básico - $25 (100 Mbps)</option>
                            <option value="Familiar">Plan Familiar - $40 (250 Mbps)</option>
                            <option value="Premium">Plan Premium - $50 (500 Mbps)</option>
                        </select>
                    </div>
                    
                    <div class="bg-gray-50 p-3 rounded">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-gray-600">Precio:</span>
                            <span id="display_price" class="font-bold text-purple-600">$25</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Velocidad:</span>
                            <span id="display_mbps" class="font-medium text-blue-600">100 Mbps</span>
                        </div>
                    </div>
                    
                    <input type="hidden" name="price" id="edit_price" value="25">
                    <input type="hidden" name="mbps" id="edit_mbps" value="100">
                </div>
                
                <div class="flex gap-2 mt-6">
                    <button type="button" onclick="closeEditModal()" 
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Actualizar Servicio
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Agregar Servicio -->
    <div id="addServiceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-xl font-bold mb-4">Agregar Servicio</h3>
            <p class="text-gray-600 mb-4">Agregar servicio al contrato <span id="add_contract_number" class="font-mono font-bold text-purple-600"></span></p>
            
            <form id="addServiceForm" action="{{ route('web.admin.services.store') }}" method="POST">
                @csrf
                
                <input type="hidden" name="contract_id" id="add_contract_id">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Plan</label>
                        <select name="plan_name" id="add_plan_name" required class="w-full p-2 border rounded">
                            <option value="Básico">Plan Básico - $25 (100 Mbps)</option>
                            <option value="Familiar">Plan Familiar - $40 (250 Mbps)</option>
                            <option value="Premium">Plan Premium - $50 (500 Mbps)</option>
                        </select>
                    </div>
                    
                    <div class="bg-slate-50 p-3 rounded-lg">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-slate-600">Precio:</span>
                            <span id="add_display_price" class="text-lg font-bold text-purple-600">$25</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-slate-600">Velocidad:</span>
                            <span id="add_display_mbps" class="text-sm font-medium text-blue-600">100 Mbps</span>
                        </div>
                    </div>
                    
                    <input type="hidden" name="price" id="add_price" value="25">
                    <input type="hidden" name="mbps" id="add_mbps" value="100">
                </div>
                
                <div class="flex gap-2 mt-6">
                    <button type="button" onclick="closeAddServiceModal()" 
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Crear Servicio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const plans = {
    'Básico': { price: 25, mbps: 100 },
    'Familiar': { price: 40, mbps: 250 },
    'Premium': { price: 50, mbps: 500 }
};

function openEditModal(id, planName, price, mbps) {
    document.getElementById('editForm').action = '/admin/services/' + id;
    document.getElementById('edit_plan_name').value = planName;
    updatePlanDisplay(planName);
    
    document.getElementById('editModal').classList.remove('hidden');
}

function updatePlanDisplay(planName) {
    const plan = plans[planName];
    if (plan) {
        document.getElementById('edit_price').value = plan.price;
        document.getElementById('edit_mbps').value = plan.mbps;
        document.getElementById('display_price').textContent = '$' + plan.price;
        document.getElementById('display_mbps').textContent = plan.mbps + ' Mbps';
    }
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// Actualizar precio y mbps al cambiar plan
document.getElementById('edit_plan_name').addEventListener('change', function() {
    updatePlanDisplay(this.value);
});

// Cerrar modal al hacer clic fuera
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});

// Modal Agregar Servicio
function openAddServiceModal(contractId, contractNumber) {
    document.getElementById('add_contract_id').value = contractId;
    document.getElementById('add_contract_number').textContent = contractNumber;
    document.getElementById('add_plan_name').value = 'Básico';
    updateAddPlanDisplay('Básico');
    
    document.getElementById('addServiceModal').classList.remove('hidden');
}

function updateAddPlanDisplay(planName) {
    const plan = plans[planName];
    if (plan) {
        document.getElementById('add_price').value = plan.price;
        document.getElementById('add_mbps').value = plan.mbps;
        document.getElementById('add_display_price').textContent = '$' + plan.price;
        document.getElementById('add_display_mbps').textContent = plan.mbps + ' Mbps';
    }
}

function closeAddServiceModal() {
    document.getElementById('addServiceModal').classList.add('hidden');
}

// Actualizar precio y mbps al cambiar plan en modal agregar
document.getElementById('add_plan_name').addEventListener('change', function() {
    updateAddPlanDisplay(this.value);
});

// Cerrar modal al hacer clic fuera
document.getElementById('addServiceModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddServiceModal();
    }
});
</script>
@endsection
