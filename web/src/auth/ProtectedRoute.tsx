import { Navigate, Outlet } from "react-router-dom";
import { useAuth } from "./useAuth";

export default function ProtectedRoute() {
  const { state } = useAuth();

  if (state.status === "loading") return <p className="text-slate-500">Loading...</p>;
  if (state.status === "signedOut") return <Navigate to="/login" replace />;
  return <Outlet />;
}