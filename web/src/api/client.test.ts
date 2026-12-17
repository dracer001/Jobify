import { afterEach, beforeEach, describe, expect, it, vi } from "vitest";
import { ApiError, request, setUnauthorizedHandler, tokenStore } from "./clinet";

function stubFetch(status: number, body?: unknown) {
  const fetchMock = vi
    .fn()
    .mockResolvedValue(new Response(body === undefined ? null : JSON.stringify(body), { status }));
  vi.stubGlobal("fetch", fetchMock);
  return fetchMock;
}

beforeEach(() => localStorage.clear());

afterEach(() => {
  vi.unstubAllGlobals();
  setUnauthorizedHandler(null);
});

describe("request", () => {
  it("sends JSON headers and no token when signed out", async () => {
    const fetchMock = stubFetch(200, { ok: true });

    await request("/ping");

    const [url, init] = fetchMock.mock.calls[0];
    expect(url).toBe("http://api.test/api/ping");
    expect(init.headers.Accept).toBe("application/json");
    expect(init.headers.Authorization).toBeUndefined();
  });

  it("attaches the saved token as a Bearer header", async () => {
    tokenStore.set("abc123");
    const fetchMock = stubFetch(200, {});

    await request("/me");

    expect(fetchMock.mock.calls[0][1].headers.Authorization).toBe("Bearer abc123");
  });

  it("throws an ApiError carrying the field errors on a 422", async () => {
    stubFetch(422, { message: "Invalid", errors: { email: ["Already taken"] } });

    const error = await request("/register", { method: "POST", body: {} }).catch((e) => e);

    expect(error).toBeInstanceOf(ApiError);
    if (!(error instanceof ApiError)) throw error;
    expect(error.status).toBe(422);
    expect(error.fieldErrors).toEqual({ email: ["Already taken"] });
  });

  it("calls the unauthorized handler on a 401 when a token was sent", async () => {
    tokenStore.set("expired");
    const handler = vi.fn();
    setUnauthorizedHandler(handler);
    stubFetch(401, { message: "Unauthenticated." });

    await request("/me").catch(() => {});

    expect(handler).toHaveBeenCalledOnce();
  });

  it("does not call the handler on a 401 when no token was sent", async () => {
    const handler = vi.fn();
    setUnauthorizedHandler(handler);
    stubFetch(401, { message: "Unauthenticated." });

    await request("/me").catch(() => {});

    expect(handler).not.toHaveBeenCalled();
  });

  it("returns nothing on a 204", async () => {
    stubFetch(204);

    await expect(request("/logout", { method: "POST" })).resolves.toBeUndefined();
  });
});