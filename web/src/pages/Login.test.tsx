import { render, screen } from "@testing-library/react";
import userEvent from "@testing-library/user-event";
import { MemoryRouter, Route, Routes } from "react-router-dom";
import { afterEach, beforeEach, describe, expect, it, vi } from "vitest";
import { tokenStore } from "../api/clinet";
import { AuthProvider } from "../auth/AuthProvider";
import Login from "./Login";

function renderLogin() {
  return render(
    <MemoryRouter initialEntries={["/login"]}>
      <AuthProvider>
        <Routes>
          <Route path="/login" element={<Login />} />
          <Route path="/dashboard" element={<p>Dashboard page</p>} />
        </Routes>
      </AuthProvider>
    </MemoryRouter>,
  );
}

function stubFetch(status: number, body: unknown) {
  const fetchMock = vi
    .fn()
    .mockResolvedValue(new Response(JSON.stringify(body), { status }));
  vi.stubGlobal("fetch", fetchMock);
  return fetchMock;
}

async function fillAndSubmit(email: string, password: string) {
  await userEvent.type(screen.getByLabelText("Email"), email);
  await userEvent.type(screen.getByLabelText("Password"), password);
  await userEvent.click(screen.getByRole("button", { name: "Log in" }));
}

beforeEach(() => localStorage.clear());
afterEach(() => vi.unstubAllGlobals());

describe("Login page", () => {
  it("shows validation messages and never calls the API for empty input", async () => {
    const fetchMock = stubFetch(200, {});
    renderLogin();

    await userEvent.click(screen.getByRole("button", { name: "Log in" }));

    expect(await screen.findByText("Enter a valid email address")).toBeInTheDocument();
    expect(fetchMock).not.toHaveBeenCalled();
  });

  it("shows the server's message under the field on a 422", async () => {
    const message = "These credentials do not match our records.";
    stubFetch(422, { message, errors: { email: [message] } });
    renderLogin();

    await fillAndSubmit("ada@example.com", "wrong-password");

    expect(await screen.findByText(message)).toBeInTheDocument();
  });

  it("saves the token and goes to the dashboard on success", async () => {
    stubFetch(200, {
      user: {
        id: 1,
        name: "Ada",
        email: "ada@example.com",
        account_type: "individual",
        bio: null,
        country: null,
        city: null,
        created_at: "2026-12-01T00:00:00Z",
      },
      token: "abc123",
    });
    renderLogin();

    await fillAndSubmit("ada@example.com", "secret123");

    expect(await screen.findByText("Dashboard page")).toBeInTheDocument();
    expect(tokenStore.get()).toBe("abc123");
  });
});