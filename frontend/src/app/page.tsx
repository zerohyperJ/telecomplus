"use client";

import { useEffect } from "react";
import { useRouter } from "next/navigation";

export default function Home() {
  const router = useRouter();

  useEffect(() => {
    // Verificar si hay token
    const token = localStorage.getItem("token");
    
    if (token) {
      // Si hay token, verificar el rol y redirigir
      fetch("/api/me", {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      })
        .then((res) => res.json())
        .then((data) => {
          if (data.role === "admin") {
            router.push("/admin");
          } else {
            router.push("/dashboard");
          }
        })
        .catch(() => {
          // Si hay error, ir al login
          router.push("/login");
        });
    } else {
      // Si no hay token, ir al login
      router.push("/login");
    }
  }, [router]);

  return (
    <div className="min-h-screen bg-gradient-to-br from-purple-100 via-purple-50 to-pink-50 flex items-center justify-center">
      <div className="text-center">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto"></div>
        <p className="mt-4 text-purple-600 font-medium">Cargando...</p>
      </div>
    </div>
  );
}
