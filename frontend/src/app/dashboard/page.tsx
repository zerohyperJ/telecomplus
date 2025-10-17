"use client";

import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from "@/components/ui/dialog";

interface User {
  id: number;
  name: string;
  email: string;
  role: string;
}

interface Service {
  id: number;
  service_code: string;
  plan_name: string;
  price: number;
  mbps: number;
  status: 'active' | 'suspended';
}

interface Contract {
  id: number;
  contract_number: string;
  start_date: string;
  status: string;
  services: Service[];
}

export default function DashboardPage() {
  const [user, setUser] = useState<User | null>(null);
  const [contracts, setContracts] = useState<Contract[]>([]);
  const [loading, setLoading] = useState(true);
  const [contractModalOpen, setContractModalOpen] = useState(false);
  const [contractForm, setContractForm] = useState({ status: "active" });
  const [mounted, setMounted] = useState(false);
  const router = useRouter();

  useEffect(() => {
    setMounted(true);
  }, []);

  useEffect(() => {
    if (!mounted) return;
    const token = localStorage.getItem("token");
    if (!token) {
      router.push("/login");
      return;
    }

    fetchUser();
    fetchContracts();
  }, [mounted]);

  const fetchUser = async () => {
    const token = localStorage.getItem("token");
    const response = await fetch("/api/me", {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    if (response.ok) {
      const data = await response.json();
      setUser(data);
    } else {
      localStorage.removeItem("token");
      router.push("/login");
    }
  };

  const fetchContracts = async () => {
    const token = localStorage.getItem("token");
    const response = await fetch("/api/contracts", {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    if (response.ok) {
      const data = await response.json();
      setContracts(data);
    }
    setLoading(false);
  };

  const handleLogout = () => {
    localStorage.removeItem("token");
    router.push("/login");
  };

  const handleCreateContract = async (e: React.FormEvent) => {
    e.preventDefault();
    const token = localStorage.getItem("token");
    const response = await fetch("/api/contracts", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify(contractForm),
    });

    if (response.ok) {
      setContractModalOpen(false);
      setContractForm({ status: "active" });
      fetchContracts();
    }
  };



  if (!mounted || loading) {
    return <div className="min-h-screen flex items-center justify-center">Loading...</div>;
  }

  return (
    <div className="min-h-screen bg-slate-50" suppressHydrationWarning={true}>
      {/* Header Profesional */}
      <div className="bg-white border-b border-slate-200 shadow-sm">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center py-4">
            <div className="flex items-center gap-4">
              <div className="w-10 h-10 bg-gradient-to-br from-purple-600 to-purple-700 rounded-lg flex items-center justify-center">
                <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </div>
              <div>
                <h1 className="text-xl font-bold text-slate-900">Mi Portal</h1>
                <p className="text-sm text-slate-500">{user?.name}</p>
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

        {/* Contracts Section */}
        <div className="flex justify-between items-center mb-6">
          <h2 className="text-2xl font-bold text-slate-900">Mi Contrato</h2>
          {contracts.length === 0 ? (
            <Dialog open={contractModalOpen} onOpenChange={setContractModalOpen}>
              <DialogTrigger asChild>
                <Button className="bg-purple-600 hover:bg-purple-700">
                  Solicitar Contrato
                </Button>
              </DialogTrigger>
              <DialogContent className="sm:max-w-md">
                <DialogHeader>
                  <DialogTitle className="text-xl font-bold">Solicitar Contrato</DialogTitle>
                  <DialogDescription>Tu contrato será creado automáticamente</DialogDescription>
                </DialogHeader>
                <form onSubmit={handleCreateContract} className="space-y-4">
                  <div className="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p className="text-sm text-blue-800">
                      <strong>📅 Fecha automática:</strong> El contrato se creará con la fecha de hoy ({new Date().toLocaleDateString('es-ES', { year: 'numeric', month: 'long', day: 'numeric' })})
                    </p>
                  </div>
                  <div className="bg-purple-50 border border-purple-200 rounded-lg p-4">
                    <p className="text-sm text-purple-800">
                      <strong>ℹ️ Nota:</strong> Solo puedes tener un contrato activo. El administrador asignará los servicios correspondientes.
                    </p>
                  </div>
                  <Button type="submit" className="w-full">
                    Crear Contrato
                  </Button>
                </form>
              </DialogContent>
            </Dialog>
          ) : (
            <div className="text-sm text-slate-500 bg-slate-100 px-4 py-2 rounded-lg">
              Ya tienes un contrato activo
            </div>
          )}
        </div>

        <div className="grid gap-6">
          {contracts.length === 0 ? (
            <div className="bg-white rounded-xl border border-slate-200 p-12 text-center">
              <div className="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg className="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <h3 className="text-xl font-bold text-slate-900 mb-2">No tienes un contrato</h3>
              <p className="text-slate-500 mb-4">Solicita tu contrato para comenzar a disfrutar de nuestros servicios</p>
            </div>
          ) : (
            contracts.map((contract) => (
              <div key={contract.id} className="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-shadow">
                <div className="mb-4">
                  <div className="flex items-center gap-2 mb-2">
                    <h3 className="text-xl font-bold text-slate-900">Contrato #{contract.contract_number}</h3>
                    <span className={`px-3 py-1 rounded-full text-xs font-medium ${
                      contract.status === 'active' ? 'bg-green-100 text-green-700' : 
                      contract.status === 'inactive' ? 'bg-gray-100 text-gray-700' :
                      contract.status === 'suspended' ? 'bg-yellow-100 text-yellow-700' : 
                      'bg-red-100 text-red-700'
                    }`}>
                      {contract.status === 'active' ? '✓ Activo' : 
                       contract.status === 'inactive' ? '○ Inactivo' :
                       contract.status === 'suspended' ? '⏸ Suspendido' : '✕ Cancelado'}
                    </span>
                  </div>
                  <p className="text-sm text-slate-500">
                    Fecha de inicio: {new Date(contract.start_date).toLocaleDateString('es-ES', { year: 'numeric', month: 'long', day: 'numeric' })}
                  </p>
                </div>
              
              {contract.services.length > 0 ? (
                <div className="space-y-3">
                  <h4 className="font-semibold text-slate-700 text-sm">Servicios Contratados:</h4>
                  {contract.services.map((service) => (
                    <div key={service.id} className={`border rounded-lg p-4 ${
                      service.status === 'suspended' ? 'bg-red-50 border-red-200' : 'bg-white border-slate-200'
                    }`}>
                      <div className="flex items-start justify-between">
                        <div className="flex items-start gap-3 flex-1">
                          <div className={`w-10 h-10 rounded-lg flex items-center justify-center ${
                            service.status === 'suspended' ? 'bg-red-100' : 'bg-purple-100'
                          }`}>
                            <svg className={`w-5 h-5 ${service.status === 'suspended' ? 'text-red-600' : 'text-purple-600'}`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                            </svg>
                          </div>
                          <div className="flex-1">
                            <div className="flex items-center gap-2 mb-1">
                              <span className={`w-3 h-3 rounded-full ${
                                service.status === 'active' ? 'bg-green-500' : 'bg-red-500'
                              }`}></span>
                              <p className="font-medium text-slate-900">{service.plan_name}</p>
                              {service.service_code && (
                                <span className="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded font-mono">
                                  {service.service_code}
                                </span>
                              )}
                              <span className={`text-xs px-2 py-0.5 rounded-full font-medium ${
                                service.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'
                              }`}>
                                {service.status === 'active' ? 'Activo' : 'Suspendido'}
                              </span>
                            </div>
                            <p className="text-sm text-slate-500">
                              {service.mbps} Mbps Internet + TV
                            </p>
                            {service.status === 'suspended' && (
                              <div className="mt-2 text-xs text-red-700 bg-red-100 px-2 py-1 rounded inline-block">
                                ⚠️ Este servicio ha sido suspendido. Contacta con soporte.
                              </div>
                            )}
                          </div>
                        </div>
                        <span className={`text-lg font-bold ${
                          service.status === 'suspended' ? 'text-red-600' : 'text-purple-600'
                        }`}>${service.price}</span>
                      </div>
                    </div>
                  ))}
                </div>
              ) : (
                <div className="text-center py-8 text-slate-400">
                  <svg className="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                  </svg>
                  <p>Esperando asignación de servicios</p>
                </div>
              )}
              </div>
            ))
          )}
        </div>
      </div>
    </div>
  );
}