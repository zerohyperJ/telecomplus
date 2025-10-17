@extends('layouts.app')

@section('title', 'Dashboard - TelecomPlus S.A.S.')

@section('content')
<div class="min-h-screen bg-gray-50" x-data="dashboard()">
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Panel de Control</h1>
                    <p class="text-gray-600">Gestiona tus contratos y servicios</p>
                </div>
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
        <!-- User Info -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold">¡Bienvenido, {{ auth()->user()->name }}!</h2>
            <p class="text-gray-600">{{ auth()->user()->email }}</p>
        </div>

        <!-- Contracts Section -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Mi Contrato</h2>
            @if($contracts->count() === 0)
                <button @click="openContractModal()" 
                        class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">
                    Solicitar Contrato
                </button>
            @else
                <div class="text-sm text-slate-500 bg-slate-100 px-4 py-2 rounded-lg">
                    Ya tienes un contrato activo
                </div>
            @endif
        </div>

        <!-- Contracts List -->
        <div class="space-y-6">
            @if($contracts->count() === 0)
                <div class="bg-white rounded-xl border border-slate-200 p-12 text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">No tienes un contrato</h3>
                    <p class="text-slate-500 mb-4">Solicita tu contrato para comenzar a disfrutar de nuestros servicios</p>
                </div>
            @else
                @foreach($contracts as $contract)
                <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-shadow">
                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <h3 class="text-xl font-bold text-slate-900">Contrato #{{ $contract->contract_number }}</h3>
                            <span class="px-3 py-1 rounded-full text-xs font-medium 
                                {{ $contract->status === 'active' ? 'bg-green-100 text-green-700' : 
                                   ($contract->status === 'inactive' ? 'bg-gray-100 text-gray-700' :
                                   ($contract->status === 'suspended' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')) }}">
                                {{ $contract->status === 'active' ? '✓ Activo' : 
                                   ($contract->status === 'inactive' ? '○ Inactivo' :
                                   ($contract->status === 'suspended' ? '⏸ Suspendido' : '✕ Cancelado')) }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-500">
                            Fecha de inicio: {{ \Carbon\Carbon::parse($contract->start_date)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
                        </p>
                    </div>
                    
                    @if($contract->services->count() > 0)
                        <div class="space-y-3">
                            <h4 class="font-semibold text-slate-700 text-sm">Servicios Contratados:</h4>
                            @foreach($contract->services as $service)
                            <div class="border rounded-lg p-4 {{ $service->status === 'suspended' ? 'bg-red-50 border-red-200' : 'bg-white border-slate-200' }}">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-start gap-3 flex-1">
                                        <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ $service->status === 'suspended' ? 'bg-red-100' : 'bg-purple-100' }}">
                                            <svg class="w-5 h-5 {{ $service->status === 'suspended' ? 'text-red-600' : 'text-purple-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="w-3 h-3 rounded-full {{ $service->status === 'active' ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                                <p class="font-medium text-slate-900">{{ $service->plan_name }}</p>
                                                @if($service->service_code)
                                                    <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded font-mono">
                                                        {{ $service->service_code }}
                                                    </span>
                                                @endif
                                                <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $service->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                    {{ $service->status === 'active' ? 'Activo' : 'Suspendido' }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-slate-500">
                                                {{ $service->mbps }} Mbps Internet + TV
                                            </p>
                                            @if($service->status === 'suspended')
                                                <div class="mt-2 text-xs text-red-700 bg-red-100 px-2 py-1 rounded inline-block">
                                                    ⚠️ Este servicio ha sido suspendido. Contacta con soporte.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="text-lg font-bold {{ $service->status === 'suspended' ? 'text-red-600' : 'text-purple-600' }}">${{ number_format($service->price, 2) }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-slate-400">
                            <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <p>Esperando asignación de servicios</p>
                        </div>
                    @endif
                </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- Modal Crear Contrato -->
    <div x-show="contractModal" x-cloak 
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
         @click.self="contractModal = false">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-xl font-bold mb-4">Solicitar Contrato</h3>
            <p class="text-gray-600 mb-4">Tu contrato será creado automáticamente</p>
            
            <form action="{{ route('web.contracts.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800">
                        <strong>📅 Fecha automática:</strong> El contrato se creará con la fecha de hoy ({{ \Carbon\Carbon::now()->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }})
                    </p>
                </div>
                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                    <p class="text-sm text-purple-800">
                        <strong>ℹ️ Nota:</strong> Solo puedes tener un contrato activo. El administrador asignará los servicios correspondientes.
                    </p>
                </div>
                
                <div class="flex gap-2">
                    <button type="button" @click="contractModal = false" 
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">
                        Crear Contrato
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function dashboard() {
    return {
        contractModal: false,
        
        openContractModal() {
            this.contractModal = true;
        }
    }
}
</script>
@endsection
