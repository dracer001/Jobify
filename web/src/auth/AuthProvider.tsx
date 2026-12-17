import { useCallback, useEffect, useMemo, useState } from "react";
import type { ReactNode } from "react";
import * as authApi from "../api/auth";
import { setUnauthorizedHandler, tokenStore } from "../api/clinet";
import { AuthContext } from "./authContext";
import type { AuthContextValue, AuthState } from "./authContext";

export function AuthProvider({ children }: { children: ReactNode }) {
  const [state, setState] = useState<AuthState>(() =>
    tokenStore.get() ? { status: "loading" } : { status: "signedOut" },
  );

  useEffect(() => {
    setUnauthorizedHandler(() => {
      tokenStore.clear();
      setState({ status: "signedOut" });
    });
    return () => setUnauthorizedHandler(null);
  }, []);

  useEffect(() => {
    if (!tokenStore.get()) return;

    const controller = new AbortController();
    authApi
      .fetchMe(controller.signal)
      .then(({ user }) => setState({ status: "signedIn", user }))
      .catch(() => {
        if (!controller.signal.aborted) setState({ status: "signedOut" });
      });

    return () => controller.abort();
  }, []);

  const register = useCallback(async (input: authApi.RegisterInput) => {
    const { user, token } = await authApi.register(input);
    tokenStore.set(token);
    setState({ status: "signedIn", user });
  }, []);

  const login = useCallback(async (input: authApi.LoginInput) => {
    const { user, token } = await authApi.login(input);
    tokenStore.set(token);
    setState({ status: "signedIn", user });
  }, []);

  const logout = useCallback(async () => {
    try {
      await authApi.logout();
    } catch {
      // the token may already be invalid: sign out locally either way
    }
    tokenStore.clear();
    setState({ status: "signedOut" });
  }, []);

  const value = useMemo<AuthContextValue>(
    () => ({ state, register, login, logout }),
    [state, register, login, logout],
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}