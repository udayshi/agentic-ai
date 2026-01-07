import assert from "node:assert/strict";
import { test } from "node:test";
import { getData } from "../src/utils_api.js";

test("getData returns array data from the API response", async () => {
  const originalFetch = globalThis.fetch;
  globalThis.fetch = async () =>
    ({
      ok: true,
      status: 200,
      json: async () => [{ id: 1 }, { id: 2 }],
    }) as Response;

  try {
    const result = await getData();
    assert.deepEqual(result, [{ id: 1 }, { id: 2 }]);
  } finally {
    globalThis.fetch = originalFetch;
  }
});

test("getData throws when the API responds with an error", async () => {
  const originalFetch = globalThis.fetch;
  globalThis.fetch = async () =>
    ({
      ok: false,
      status: 500,
      json: async () => ({ message: "oops" }),
    }) as Response;

  try {
    await assert.rejects(() => getData(), /JSONPlaceholder returned HTTP 500/);
  } finally {
    globalThis.fetch = originalFetch;
  }
});

test("getData throws when the response payload is not an array", async () => {
  const originalFetch = globalThis.fetch;
  globalThis.fetch = async () =>
    ({
      ok: true,
      status: 200,
      json: async () => ({ id: 1 }),
    }) as Response;

  try {
    await assert.rejects(() => getData(), /Invalid JSON response/);
  } finally {
    globalThis.fetch = originalFetch;
  }
});
