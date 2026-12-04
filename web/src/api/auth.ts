import { request } from "./clinet";

export type AccountType = "individual" | "organization";

export type User = {
  id: number;
  name: string;
  email: string;
  account_type: AccountType;
  bio: string | null;
  country: string | null;
  city: string | null;
  created_at: string;
};

export type AuthResponse = { user: User; token: string };

export type RegisterInput = {
  name: string;
  email: string;
  password: string;
  account_type: AccountType;
};

export type LoginInput = { email: string; password: string };

export const register = (input: RegisterInput) =>
  request<AuthResponse>("/register", { method: "POST", body: input });

export const login = (input: LoginInput) =>
  request<AuthResponse>("/login", { method: "POST", body: input });

export const logout = () => request<void>("/logout", { method: "POST" });

export const fetchMe = (signal?: AbortSignal) =>
  request<{ user: User }>("/me", { signal });