"use client";

import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from "@/components/ui/dialog";
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle, AlertDialogTrigger } from "@/components/ui/alert-dialog";

interface User {
  id: number;
  name: string;
  email: string;
  role: string;
  contracts: Contract[];
}

interface Contract {
  id: number;
  contract_number: string;
  start_date: string;
  status: string;
  services: Service[];
}

interface Service {
  id: number;
  service_code: string;
  plan_name: string;
  price: number;
  mbps: number;
  status: 'active' | 'suspended';
  contract: {
    contract_number: string;
    user: {
      name: string;
      email: string;
    };
  };
}

interface Stats {
  total_clients: number;
  total_contracts: number;
  total_services: number;
  active_contracts: number;
}

export default function AdminPage() {
  const [user, setUser] = useState<User | null>(null);
  const [clients, setClients] = useState<User[]>([]);
  const [services, setServices] = useState<Service[]>([]);
  const [stats, setStats] = useState<Stats | null>(null);
  const [loading, setLoading] = useState(true);
  const [serviceModalOpen, setServiceModalOpen] = useState(false);
  const [selectedContractId, setSelectedContractId] = useState<number | null>(null);
  const [searchQuery, setSearchQuery] = useState("");
  const [searchResult, setSearchResult] = useState<User | null>(null);
  const [searchLoading, setSearchLoading] = useState(false);
  const [searchPerformed, setSearchPerformed] = useState(false);
  const [serviceForm, setServiceForm] = useState({
    contract_id: "",
    plan_name: "Básico",
    price: "25",
    mbps: "100"
  });

  const plans = {
    "Básico": { price: 25, mbps: 100 },
    "Familiar": { price: 40, mbps: 250 },
    "Premium": { price: 50, mbps: 500 }
  };
  const [editServiceModalOpen, setEditServiceModalOpen] = useState(false);
  const [selectedService, setSelectedService] = useState<Service | null>(null);
  const [editForm, setEditForm] = useState({
    plan_name: "Básico",
    price: "25",
    mbps: "100"
  });

  const handlePlanChange = (planName: string, isEdit: boolean = false) => {
    const plan = plans[planName as keyof typeof plans];
    if (plan) {
      if (isEdit) {
        setEditForm({
          ...editForm,
          plan_name: planName,
          price: plan.price.toString(),
          mbps: plan.mbps.toString()
        });
      } else {
        setServiceForm({
          ...serviceForm,
          plan_name: planName,
          price: plan.price.toString(),
          mbps: plan.mbps.toString()
        });
      }
    }
  };
  const router = useRouter();

  useEffect(() => {
    const token = localStorage.getItem("token");
    if (!token) {
      router.push("/login");
      return;
    }

    checkAdminAccess();
  }, []);

  const checkAdminAccess = async () => {
    const token = localStorage.getItem("token");
    const response = await fetch("/api/me", {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    if (response.ok) {
      const userData = await response.json();
      if (userData.role !== 'admin') {
        router.push("/dashboard");
        return;
      }
      setUser(userData);
      fetchAdminData();
    } else {
      localStorage.removeItem("token");
      router.push("/login");
    }
  };

  const fetchAdminData = async () => {
    const token = localStorage.getItem("token");

    // Fetch stats
    const statsResponse = await fetch("/api/admin/dashboard-stats", {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    if (statsResponse.ok) {
      const statsData = await statsResponse.json();
      setStats(statsData);
    }

    // Fetch clients
    const clientsResponse = await fetch("/api/admin/clients", {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    if (clientsResponse.ok) {
      const clientsData = await clientsResponse.json();
      setClients(clientsData);
    }

    // Fetch services
    const servicesResponse = await fetch("/api/admin/services", {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    if (servicesResponse.ok) {
      const servicesData = await servicesResponse.json();
      setServices(servicesData);
    }

    setLoading(false);
  };

  const handleLogout = () => {
    localStorage.removeItem("token");
    router.push("/login");
  };

  const handleCreateService = async (e: React.FormEvent) => {
    e.preventDefault();
    const token = localStorage.getItem("token");
    const response = await fetch("/api/admin/services", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify({
        contract_id: Number(selectedContractId),
        plan_name: serviceForm.plan_name,
        price: parseFloat(serviceForm.price),
        mbps: parseInt(serviceForm.mbps)
      }),
    });

    if (response.ok) {
      setServiceModalOpen(false);
      setServiceForm({
        contract_id: "",
        plan_name: "Básico",
        price: "25",
        mbps: "100"
      });
      fetchAdminData();
    }
  };

  const openServiceModal = (contractId: number) => {
    setSelectedContractId(contractId);
    setServiceModalOpen(true);
  };

  const openEditServiceModal = (service: Service) => {
    setSelectedService(service);
    setEditForm({
      plan_name: service.plan_name,
      price: service.price.toString(),
      mbps: service.mbps.toString()
    });
    setEditServiceModalOpen(true);
  };

  const handleUpdateService = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedService) return;

    const token = localStorage.getItem("token");
    const response = await fetch(`/api/admin/services/${selectedService.id}`, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify({
        plan_name: editForm.plan_name,
        price: parseFloat(editForm.price),
        mbps: parseInt(editForm.mbps)
      }),
    });

    if (response.ok) {
      setEditServiceModalOpen(false);
      setSelectedService(null);
      fetchAdminData();
    }
  };

  const handleDeleteService = async (serviceId: number) => {
    const token = localStorage.getItem("token");
    const response = await fetch(`/api/admin/services/${serviceId}`, {
      method: "DELETE",
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    if (response.ok) {
      fetchAdminData();
    }
  };

  const handleToggleServiceStatus = async (serviceId: number, currentStatus: string) => {
    const token = localStorage.getItem("token");
    const newStatus = currentStatus === 'active' ? 'suspended' : 'active';
    
    const response = await fetch(`/api/admin/services/${serviceId}/status`, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify({ status: newStatus }),
    });

    if (response.ok) {
      fetchAdminData();
    }
  };

  const handleDeleteContract = async (contractId: number) => {
    const token = localStorage.getItem("token");
    const response = await fetch(`/api/admin/contracts/${contractId}`, {
      method: "DELETE",
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    if (response.ok) {
      fetchAdminData();
    } else {
      const error = await response.json();
      alert(error.error || 'No se puede eliminar el contrato');
    }
  };

  const handleToggleContractStatus = async (contractId: number, currentStatus: string) => {
    const token = localStorage.getItem("token");
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

    const response = await fetch(`/api/admin/contracts/${contractId}/status`, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify({ status: newStatus }),
    });

    if (response.ok) {
      fetchAdminData();
    }
  };

  const handleSearchContract = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!searchQuery.trim()) return;

    setSearchLoading(true);
    setSearchResult(null);
    setSearchPerformed(false);

    const token = localStorage.getItem("token");
    const url = `/api/admin/contracts/search/${searchQuery.trim()}`;
    console.log('Searching contract:', { query: searchQuery.trim(), url, hasToken: !!token });
    
    try {
      const response = await fetch(url, {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      });

      console.log('Response status:', response.status);
      
      if (response.ok) {
        const data = await response.json();
        console.log('Search result:', data);
        setSearchResult(data);
      } else {
        const errorText = await response.text();
        console.log('Search failed:', { status: response.status, error: errorText });
        setSearchResult(null);
      }
    } catch (error) {
      console.error('Search error:', error);
      setSearchResult(null);
    }
    setSearchPerformed(true);
    setSearchLoading(false);
  };

  const clearSearch = () => {
    setSearchQuery("");
    setSearchResult(null);
    setSearchPerformed(false);
  };

  if (loading) {
    return <div className="min-h-screen flex items-center justify-center">Loading...</div>;
  }

  return (
    <div className="min-h-screen bg-slate-50" suppressHydrationWarning={true}>
      {/* Header Profesional */}
      <div className="bg-white border-b border-slate-200 shadow-sm">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center py-4">
            <div className="flex items-center gap-4">
              <div className="flex items-center gap-3">
                <div className="w-10 h-10 bg-gradient-to-br from-purple-600 to-purple-700 rounded-lg flex items-center justify-center">
                  <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                  </svg>
                </div>
                <div>
                  <h1 className="text-xl font-bold text-slate-900">Dashboard Administrativo</h1>
                  <p className="text-sm text-slate-500">TelecomPlus S.A.S.</p>
                </div>
              </div>
            </div>
            <Button onClick={handleLogout} variant="outline" className="border-slate-300 hover:bg-slate-50">
              <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              Salir
            </Button>
          </div>
        </div>
      </div>

      <div className="max-w-7xl mx-auto p-6">
        {/* Métricas Profesionales */}
        {stats && (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            {/* Clientes */}
            <div className="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-shadow">
              <div className="flex items-center justify-between mb-4">
                <div className="flex items-center gap-3">
                  <div className="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg className="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                  </div>
                </div>
                <span className="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">Activo</span>
              </div>
              <div className="text-3xl font-bold text-slate-900 mb-1">{stats.total_clients}</div>
              <div className="text-sm text-slate-500 font-medium">Clientes Registrados</div>
              <div className="mt-4 flex items-center text-xs text-slate-400">
                <svg className="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clipRule="evenodd" />
                </svg>
                Actualizado ahora
              </div>
            </div>

            {/* Contratos */}
            <div className="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-shadow">
              <div className="flex items-center justify-between mb-4">
                <div className="flex items-center gap-3">
                  <div className="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center">
                    <svg className="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                  </div>
                </div>
                <span className="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Total</span>
              </div>
              <div className="text-3xl font-bold text-slate-900 mb-1">{stats.total_contracts}</div>
              <div className="text-sm text-slate-500 font-medium">Contratos Totales</div>
              <div className="mt-4 flex items-center text-xs text-slate-400">
                <svg className="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clipRule="evenodd" />
                </svg>
                Actualizado ahora
              </div>
            </div>

            {/* Servicios */}
            <div className="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-shadow">
              <div className="flex items-center justify-between mb-4">
                <div className="flex items-center gap-3">
                  <div className="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center">
                    <svg className="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                    </svg>
                  </div>
                </div>
                <span className="text-xs font-medium text-purple-600 bg-purple-50 px-2 py-1 rounded-full">Online</span>
              </div>
              <div className="text-3xl font-bold text-slate-900 mb-1">{stats.total_services}</div>
              <div className="text-sm text-slate-500 font-medium">Servicios Activos</div>
              <div className="mt-4 flex items-center text-xs text-slate-400">
                <svg className="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clipRule="evenodd" />
                </svg>
                Actualizado ahora
              </div>
            </div>

            {/* Contratos Activos */}
            <div className="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-shadow">
              <div className="flex items-center justify-between mb-4">
                <div className="flex items-center gap-3">
                  <div className="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center">
                    <svg className="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                </div>
                <span className="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-1 rounded-full">Activo</span>
              </div>
              <div className="text-3xl font-bold text-slate-900 mb-1">{stats.active_contracts}</div>
              <div className="text-sm text-slate-500 font-medium">Contratos Activos</div>
              <div className="mt-4 flex items-center text-xs text-slate-400">
                <svg className="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clipRule="evenodd" />
                </svg>
                Actualizado ahora
              </div>
            </div>
          </div>
        )}

        {/* Buscador de Contratos */}
        <div className="mb-8">
          <Card>
            <CardHeader>
              <CardTitle>Buscar Contrato</CardTitle>
              <CardDescription>Busca un contrato por su número (ej: CT2927697D)</CardDescription>
            </CardHeader>
            <CardContent>
              <form onSubmit={handleSearchContract} className="flex gap-2">
                <Input
                  type="text"
                  placeholder="Ingresa el número de contrato..."
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value.toUpperCase())}
                  className="flex-1"
                />
                <Button type="submit" disabled={searchLoading} className="bg-purple-600 hover:bg-purple-700">
                  {searchLoading ? "Buscando..." : "Buscar"}
                </Button>
                {searchQuery && (
                  <Button type="button" variant="outline" onClick={clearSearch}>
                    Limpiar
                  </Button>
                )}
              </form>

              {searchResult && (
                <div className="mt-4 border rounded-lg p-4 bg-green-50 border-green-200">
                  <div className="flex items-center gap-2 mb-3">
                    <svg className="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h4 className="font-bold text-green-900">Contrato encontrado</h4>
                  </div>
                  <div className="space-y-2">
                    <div className="flex items-center justify-between">
                      <span className="text-sm text-gray-600">Cliente:</span>
                      <span className="font-medium">{searchResult.name}</span>
                    </div>
                    <div className="flex items-center justify-between">
                      <span className="text-sm text-gray-600">Email:</span>
                      <span className="font-medium">{searchResult.email}</span>
                    </div>
                    {searchResult.contracts.length > 0 && (
                      <>
                        <div className="flex items-center justify-between">
                          <span className="text-sm text-gray-600">Número de contrato:</span>
                          <span className="font-mono font-bold text-purple-600">{searchResult.contracts[0].contract_number}</span>
                        </div>
                        <div className="flex items-center justify-between">
                          <span className="text-sm text-gray-600">Fecha inicio:</span>
                          <span className="font-medium">{new Date(searchResult.contracts[0].start_date).toLocaleDateString('es-ES')}</span>
                        </div>
                        <div className="flex items-center justify-between">
                          <span className="text-sm text-gray-600">Estado:</span>
                          <span className={`px-2 py-1 rounded-full text-xs font-medium ${searchResult.contracts[0].status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'
                            }`}>
                            {searchResult.contracts[0].status === 'active' ? 'Activo' : 'Inactivo'}
                          </span>
                        </div>
                        {searchResult.contracts[0].services.length > 0 && (
                          <div className="mt-3 pt-3 border-t border-green-200">
                            <p className="text-sm font-medium text-gray-700 mb-2">Servicio:</p>
                            <div className="bg-white p-2 rounded border border-green-200">
                              <div className="flex items-center justify-between">
                                <div>
                                  <div className="font-medium">{searchResult.contracts[0].services[0].plan_name}</div>
                                  <div className="text-xs text-blue-600">{searchResult.contracts[0].services[0].mbps} Mbps</div>
                                </div>
                                <div className="text-right">
                                  <div className="font-bold text-purple-600">${searchResult.contracts[0].services[0].price}</div>
                                  <div className="text-xs text-gray-500">{searchResult.contracts[0].services[0].service_code}</div>
                                </div>
                              </div>
                            </div>
                          </div>
                        )}
                      </>
                    )}
                  </div>
                </div>
              )}

              {searchPerformed && !searchLoading && !searchResult && (
                <div className="mt-4 border rounded-lg p-4 bg-red-50 border-red-200">
                  <div className="flex items-center gap-2">
                    <svg className="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <p className="text-red-900 font-medium">No se encontró ningún contrato con ese número</p>
                  </div>
                </div>
              )}
            </CardContent>
          </Card>
        </div>

        {/* Planes Disponibles */}
        <div className="mb-8">
          <div className="bg-white rounded-xl border border-slate-200 p-6">
            <h3 className="text-lg font-bold text-slate-900 mb-4">Planes Disponibles</h3>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div className="border-2 border-purple-200 rounded-lg p-4 hover:border-purple-400 transition-colors">
                <div className="flex items-center justify-between mb-2">
                  <h4 className="font-bold text-purple-900">Plan Básico</h4>
                  <span className="text-2xl font-bold text-purple-600">$25</span>
                </div>
                <ul className="text-sm text-slate-600 space-y-1">
                  <li>✓ 100 Mbps Internet</li>
                  <li>✓ TV Básica</li>
                </ul>
              </div>
              <div className="border-2 border-blue-200 rounded-lg p-4 hover:border-blue-400 transition-colors">
                <div className="flex items-center justify-between mb-2">
                  <h4 className="font-bold text-blue-900">Plan Familiar</h4>
                  <span className="text-2xl font-bold text-blue-600">$40</span>
                </div>
                <ul className="text-sm text-slate-600 space-y-1">
                  <li>✓ 250 Mbps Internet</li>
                  <li>✓ TV Premium</li>
                </ul>
              </div>
              <div className="border-2 border-amber-200 rounded-lg p-4 hover:border-amber-400 transition-colors">
                <div className="flex items-center justify-between mb-2">
                  <h4 className="font-bold text-amber-900">Plan Premium</h4>
                  <span className="text-2xl font-bold text-amber-600">$50</span>
                </div>
                <ul className="text-sm text-slate-600 space-y-1">
                  <li>✓ 500 Mbps Internet</li>
                  <li>✓ TV Premium Plus</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        {/* Clients and Services */}
        <div className="space-y-6">
          {/* Clients Section */}
          <Card>
            <CardHeader>
              <CardTitle>Clientes</CardTitle>
              <CardDescription>Lista de todos los clientes registrados</CardDescription>
            </CardHeader>
            <CardContent>
              <div className="space-y-4">
                {clients.map((client) => (
                  <div key={client.id} className="border rounded-lg p-4">
                    <div className="flex justify-between items-start mb-2">
                      <div>
                        <h4 className="font-semibold">{client.name}</h4>
                        <p className="text-sm text-gray-600">{client.email}</p>
                      </div>
                      <span className={`text-sm ${client.contracts.length > 0 ? 'text-green-600 font-medium' : 'text-gray-500'}`}>
                        {client.contracts.length > 0 ? '1 Contrato' : 'Sin contrato'}
                      </span>
                    </div>
                    {client.contracts.length > 0 ? (
                      <div className="space-y-2">
                        {client.contracts.map((contract) => (
                          <div key={contract.id} className="bg-gray-50 p-3 rounded">
                            <div className="flex justify-between items-start">
                              <div className="flex-1">
                                <div className="flex items-center justify-between mb-1">
                                  <div className="flex items-center gap-2">
                                    <span className="font-medium text-slate-900">{contract.contract_number}</span>
                                    <button
                                      onClick={() => handleToggleContractStatus(contract.id, contract.status)}
                                      className={`text-xs px-2 py-0.5 rounded-full cursor-pointer transition-colors ${contract.status === 'active'
                                        ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                        }`}
                                    >
                                      {contract.status === 'active' ? 'Activo' : 'Inactivo'}
                                    </button>
                                  </div>
                                  {contract.services.length === 0 && (
                                    <AlertDialog>
                                      <AlertDialogTrigger asChild>
                                        <Button size="sm" variant="destructive" className="h-6 text-xs">
                                          Eliminar Contrato
                                        </Button>
                                      </AlertDialogTrigger>
                                      <AlertDialogContent>
                                        <AlertDialogHeader>
                                          <AlertDialogTitle>¿Eliminar contrato?</AlertDialogTitle>
                                          <AlertDialogDescription>
                                            Esta acción eliminará el contrato {contract.contract_number} permanentemente.
                                          </AlertDialogDescription>
                                        </AlertDialogHeader>
                                        <AlertDialogFooter>
                                          <AlertDialogCancel>Cancelar</AlertDialogCancel>
                                          <AlertDialogAction onClick={() => handleDeleteContract(contract.id)}>
                                            Eliminar
                                          </AlertDialogAction>
                                        </AlertDialogFooter>
                                      </AlertDialogContent>
                                    </AlertDialog>
                                  )}
                                </div>
                                <div className="text-xs text-gray-500 mb-2">
                                  Fecha inicio: {new Date(contract.start_date).toLocaleDateString('es-ES')}
                                </div>

                                {contract.services.length > 0 ? (
                                  <div className="bg-white p-2.5 rounded border border-slate-200 mt-2">
                                    <div className="flex items-center justify-between">
                                      <div>
                                        <div className="text-sm font-medium text-slate-900 mb-0.5">
                                          Plan {contract.services[0].plan_name}
                                        </div>
                                        {contract.services[0].mbps && (
                                          <div className="text-xs text-blue-600 font-medium">
                                            {contract.services[0].mbps} Mbps Internet
                                          </div>
                                        )}
                                      </div>
                                      <div className="text-right">
                                        <div className="text-base font-bold text-purple-600">${contract.services[0].price}</div>
                                        <div className="text-xs text-gray-500 font-mono">{contract.services[0].service_code}</div>
                                      </div>
                                    </div>
                                  </div>
                                ) : (
                                  <div className="text-xs text-amber-600 bg-amber-50 p-2 rounded mt-2 font-medium">
                                    ⚠️ Sin servicio asignado
                                  </div>
                                )}
                              </div>

                              {contract.services.length === 0 && (
                                <Dialog open={serviceModalOpen && selectedContractId === contract.id} onOpenChange={(open) => {
                                  setServiceModalOpen(open);
                                  if (!open) setSelectedContractId(null);
                                }}>
                                  <DialogTrigger asChild>
                                    <Button
                                      size="sm"
                                      onClick={() => openServiceModal(contract.id)}
                                      className="bg-blue-600 hover:bg-blue-700 ml-2"
                                    >
                                      Agregar Servicio
                                    </Button>
                                  </DialogTrigger>
                                  <DialogContent>
                                    <DialogHeader>
                                      <DialogTitle>Agregar Servicio</DialogTitle>
                                      <DialogDescription>
                                        Agregar servicio al contrato {contract.contract_number}
                                      </DialogDescription>
                                    </DialogHeader>
                                    <form onSubmit={handleCreateService} className="space-y-4">
                                      <div>
                                        <Label htmlFor="plan_name">Plan</Label>
                                        <select
                                          id="plan_name"
                                          className="w-full p-2 border rounded mt-1"
                                          value={serviceForm.plan_name}
                                          onChange={(e) => handlePlanChange(e.target.value)}
                                          required
                                        >
                                          <option value="Básico">Plan Básico - $25 (100 Mbps)</option>
                                          <option value="Familiar">Plan Familiar - $40 (250 Mbps)</option>
                                          <option value="Premium">Plan Premium - $50 (500 Mbps)</option>
                                        </select>
                                      </div>
                                      <div className="bg-slate-50 p-3 rounded-lg">
                                        <div className="flex justify-between items-center mb-1">
                                          <span className="text-sm text-slate-600">Precio:</span>
                                          <span className="text-lg font-bold text-purple-600">${serviceForm.price}</span>
                                        </div>
                                        <div className="flex justify-between items-center">
                                          <span className="text-sm text-slate-600">Velocidad:</span>
                                          <span className="text-sm font-medium text-blue-600">{serviceForm.mbps} Mbps</span>
                                        </div>
                                      </div>
                                      <Button type="submit" className="w-full">Crear Servicio</Button>
                                    </form>
                                  </DialogContent>
                                </Dialog>
                              )}
                            </div>
                          </div>
                        ))}
                      </div>
                    ) : (
                      <div className="text-sm text-gray-500 italic mt-2">Sin contratos</div>
                    )}
                  </div>
                ))}
              </div>
            </CardContent>
          </Card>

          {/* All Services Section */}
          <Card>
            <CardHeader>
              <CardTitle>Todos los Servicios</CardTitle>
              <CardDescription>Lista completa de servicios activos</CardDescription>
            </CardHeader>
            <CardContent>
              <div className="space-y-3">
                {services.map((service) => (
                  <div key={service.id} className="flex justify-between items-center p-3 border rounded-lg hover:bg-gray-50 transition-colors">
                    <div className="flex items-center space-x-3">
                      <span className={`w-3 h-3 rounded-full ${service.status === 'active' ? 'bg-green-500' : 'bg-gray-400'}`}></span>
                      <div>
                        <div className="flex items-center gap-2">
                          <span className="font-medium">{service.plan_name}</span>
                          <span className="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded font-mono">
                            {service.service_code}
                          </span>
                          <span className={`text-xs px-2 py-0.5 rounded-full font-medium ${
                            service.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'
                          }`}>
                            {service.status === 'active' ? 'Activo' : 'Suspendido'}
                          </span>
                        </div>
                        <div className="text-sm text-gray-600">
                          {service.contract.contract_number} - {service.contract.user.name}
                        </div>
                        <div className="text-xs text-blue-600">{service.mbps} Mbps Internet + TV</div>
                      </div>
                    </div>
                    <div className="text-right flex items-center space-x-2">
                      <div>
                        <div className="font-semibold">${service.price}</div>
                        <div className="text-xs text-gray-500">{service.service_code}</div>
                      </div>
                      <Button
                        size="sm"
                        variant="outline"
                        onClick={() => openEditServiceModal(service)}
                      >
                        Editar
                      </Button>
                      <Button
                        size="sm"
                        variant={service.status === 'active' ? 'secondary' : 'default'}
                        onClick={() => handleToggleServiceStatus(service.id, service.status)}
                      >
                        {service.status === 'active' ? 'Suspender' : 'Activar'}
                      </Button>
                      <AlertDialog>
                        <AlertDialogTrigger asChild>
                          <Button size="sm" variant="destructive">
                            Eliminar
                          </Button>
                        </AlertDialogTrigger>
                        <AlertDialogContent>
                          <AlertDialogHeader>
                            <AlertDialogTitle>¿Estás seguro?</AlertDialogTitle>
                            <AlertDialogDescription>
                              Esta acción eliminará el servicio permanentemente.
                            </AlertDialogDescription>
                          </AlertDialogHeader>
                          <AlertDialogFooter>
                            <AlertDialogCancel>Cancelar</AlertDialogCancel>
                            <AlertDialogAction onClick={() => handleDeleteService(service.id)}>
                              Eliminar
                            </AlertDialogAction>
                          </AlertDialogFooter>
                        </AlertDialogContent>
                      </AlertDialog>
                    </div>
                  </div>
                ))}
              </div>
            </CardContent>
          </Card>
        </div>
      </div>

      {/* Edit Service Modal */}
      <Dialog open={editServiceModalOpen} onOpenChange={(open) => {
        setEditServiceModalOpen(open);
        if (!open) setSelectedService(null);
      }}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>Editar Servicio</DialogTitle>
            <DialogDescription>
              Editar servicio {selectedService?.plan_name}
            </DialogDescription>
          </DialogHeader>
          <form onSubmit={handleUpdateService} className="space-y-4">
            <div>
              <Label htmlFor="edit-plan_name">Plan</Label>
              <select
                id="edit-plan_name"
                className="w-full p-2 border rounded mt-1"
                value={editForm.plan_name}
                onChange={(e) => handlePlanChange(e.target.value, true)}
              >
                <option value="Básico">Plan Básico - $25 (100 Mbps)</option>
                <option value="Familiar">Plan Familiar - $40 (250 Mbps)</option>
                <option value="Premium">Plan Premium - $50 (500 Mbps)</option>
              </select>
            </div>
            <div className="bg-slate-50 p-3 rounded-lg">
              <div className="flex justify-between items-center mb-1">
                <span className="text-sm text-slate-600">Precio:</span>
                <span className="text-lg font-bold text-purple-600">${editForm.price}</span>
              </div>
              <div className="flex justify-between items-center">
                <span className="text-sm text-slate-600">Velocidad:</span>
                <span className="text-sm font-medium text-blue-600">{editForm.mbps} Mbps</span>
              </div>
            </div>
            <Button type="submit" className="w-full">Actualizar Servicio</Button>
          </form>
        </DialogContent>
      </Dialog>
    </div>
  );
}