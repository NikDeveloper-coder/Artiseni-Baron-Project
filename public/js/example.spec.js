const { test, expect } = require('@playwright/test');

const BASE = 'https://tour.malibestresort.com';

// Helper sleep
const sleep = ms => new Promise(r => setTimeout(r, ms));

// Retry reload helper
async function safeReload(page, maxRetries = 3) {
  for (let i = 0; i < maxRetries; i++) {
    try {
      await page.reload({ waitUntil: 'domcontentloaded' });
      return;
    } catch (e) {
      console.warn(`Reload attempt ${i + 1} failed, retrying...`);
      await sleep(500);
    }
  }
  throw new Error('Reload failed after max retries');
}

test.describe('🎯 Brutal Blackbox Public Endpoint Stress & Exploit Tests 🎯', () => {

  // 1. Rate limit flood on public endpoints
  test('Rate-limit flood on public calendar & booking endpoints', async ({ page, request }) => {
    const endpoints = [
      '/public-calendar',
      '/public-calendar/bookings',
      '/public-calendar/summary',
      '/packageBooking',
      '/physical-booking',
      '/generate-physical-token',
    ];

    for (const ep of endpoints) {
      for (let i = 0; i < 15; i++) {
        const url = `${BASE}${ep}`;
        try {
          const res = await request.get(url);
          expect(res.status()).toBeLessThan(500); // Not server error
        } catch (e) {
          console.warn(`Error on ${url} request #${i + 1}: ${e.message}`);
        }
      }
    }
  });

  // 2. Brutal malformed fuzzing on booking save (public POST)
  test('Booking save endpoint fuzzing with malformed payloads', async ({ request }) => {
    const payloads = [
      { name: '', phone: '123', package_id: 1 },
      { name: '<script>alert(1)</script>', phone: 'abc', package_id: 'x' },
      { name: '正常', phone: '＋６６６', package_id: -1 },
      { name: 'a'.repeat(5000), phone: '9'.repeat(50), package_id: 9999999999 },
      { name: "' OR 1=1 --", phone: '123', package_id: 1 },
      { name: null, phone: null, package_id: null },
      {},
      { random: 'data' },
    ];

    for (const data of payloads) {
      const res = await request.post(`${BASE}/booking/save`, { data });
      expect(res.status()).toBeGreaterThanOrEqual(400);
    }
  });

  // 3. Attempt unauthorized access to protected routes (should redirect or 401)
  test('Unauthorized access attempt to vendor and admin dashboards', async ({ page }) => {
    const protectedRoutes = [
      '/vendor/dashboard',
      '/vendor/packages',
      '/vendor/add_product',
      '/vendor/manage_products',
      '/admin/dashboard',
      '/admin/packages',
      '/admin/vendors',
    ];

    for (const route of protectedRoutes) {
      await page.goto(`${BASE}${route}`);
      await sleep(500);
      expect(page.url()).not.toContain(route); // Should redirect away
      // Optional: expect login form visible
      await expect(page.locator('form')).toBeVisible();
    }
  });

  // 4. Check CSRF tokens on public POST forms if accessible
  test('Check CSRF tokens on public accessible forms', async ({ page }) => {
    const formPages = [
      '/vendor/add_product',
      '/builder/editor',
    ];

    for (const url of formPages) {
      await page.goto(`${BASE}${url}`);
      const csrfInput = await page.locator('input[name=csrf_token]');
      if (await csrfInput.count() > 0) {
        const token = await csrfInput.inputValue();
        expect(token.length).toBeGreaterThan(0);
      }
    }
  });

  // 5. Corrupted payload attempts on builder save endpoint
  test('Builder save corrupted payload fuzzing', async ({ request }) => {
    const corruptPayloads = [
      { layout: '}{ invalid json', components: null },
      { layout: '', components: [] },
      { layout: null, components: {} },
      { layout: JSON.stringify({ foo: 'bar' }), components: "not-an-array" },
    ];

    for (const payload of corruptPayloads) {
      const res = await request.post(`${BASE}/builder/save`, { data: payload });
      expect([400, 422, 404]).toContain(res.status());
    }
  });

  // 6. Stress test public pages by loading them in parallel
  test('Stress test public pages in parallel', async ({ browser }) => {
    const urls = [
      '/',
      '/public-calendar',
      '/packageBooking',
      '/physical-booking',
      '/builder/view',
    ];

    const context = await browser.newContext();
    const pages = [];

    for (let i = 0; i < urls.length; i++) {
      const page = await context.newPage();
      pages.push(page);
    }

    await Promise.all(pages.map((p, i) => p.goto(`${BASE}${urls[i]}`)));
    await Promise.all(pages.map(p => expect(p.locator('body')).toBeVisible()));

    for (const p of pages) await p.close();
    await context.close();
  });

  // 7. Chaos network simulation (flaky connections + reloads on public page)
  test('Chaos network: flaky reloads on public home page', async ({ page }) => {
    await page.goto(BASE);

    await page.route('**/*', async route => {
      const req = route.request();
      if (req.resourceType() === 'document') {
        await route.continue();
        return;
      }
      if (Math.random() < 0.25) {
        await route.abort();
      } else if (Math.random() < 0.25) {
        await sleep(1000);
        await route.continue();
      } else {
        await route.continue();
      }
    });

    for (let i = 0; i < 5; i++) {
      await safeReload(page);
      await expect(page.locator('body')).toBeVisible();
    }
  });

  // 8. Test invalid URLs and unexpected methods on key endpoints
  test('Invalid URLs and HTTP methods testing', async ({ request }) => {
    const invalidPaths = [
      '/vendor/login/extra',
      '/admin/login/123',
      '/booking/save/extra',
      '/builder/save/extra',
    ];

    for (const path of invalidPaths) {
      const resGet = await request.get(`${BASE}${path}`);
      expect(resGet.status()).toBeGreaterThanOrEqual(400);

      const resPost = await request.post(`${BASE}${path}`, { data: {} });
      expect(resPost.status()).toBeGreaterThanOrEqual(400);
    }
  });

  // ==== NEW ATTACK TESTS START HERE ====

  // 9. SQL Injection fuzzing on booking save
  test('SQL Injection fuzzing on booking save endpoint', async ({ request }) => {
    const sqliPayloads = [
      { name: "' OR '1'='1", phone: '123', package_id: 1 },
      { name: "'; DROP TABLE users; --", phone: '123', package_id: 1 },
      { name: "' OR 1=1--", phone: 'abc', package_id: 1 },
      { name: '" OR ""="', phone: '000', package_id: 1 },
    ];

    for (const data of sqliPayloads) {
      const res = await request.post(`${BASE}/booking/save`, { data });
      expect(res.status()).not.toBe(200);
    }
  });

  // 10. XSS injection fuzzing on booking save
  test('XSS injection fuzzing on booking save endpoint', async ({ request }) => {
    const xssPayloads = [
      { name: '<script>alert(1)</script>', phone: '123', package_id: 1 },
      { name: '<img src=x onerror=alert(1)>', phone: '123', package_id: 1 },
      { name: '"><svg/onload=alert(1)>', phone: '123', package_id: 1 },
    ];

    for (const data of xssPayloads) {
      const res = await request.post(`${BASE}/booking/save`, { data });
      expect(res.status()).not.toBe(200);
    }
  });

  // 11. HTTP method override tunneling attempts
  test('HTTP method override tunneling attempts', async ({ request }) => {
    const endpoints = ['/booking/save', '/vendor/save_product', '/builder/save'];

    for (const ep of endpoints) {
      const res = await request.post(`${BASE}${ep}`, {
        data: { dummy: 'data' },
        headers: {
          'X-HTTP-Method-Override': 'DELETE',
        }
      });
      expect(res.status()).not.toBe(200);
    }
  });

  // 12. Massive payload flood (DoS style) on booking save
  test('Massive payload flood on booking save endpoint', async ({ request }) => {
    const hugeString = 'A'.repeat(10 * 1024 * 1024); // 10 MB string
    const data = {
      name: hugeString,
      phone: hugeString,
      package_id: 999999999,
    };

    const res = await request.post(`${BASE}/booking/save`, { data });
    expect(res.status()).toBeGreaterThanOrEqual(400);
  });

  // 13. Parameter pollution attack on booking save
  test('Parameter pollution test on booking save', async ({ request }) => {
    const url = `${BASE}/booking/save?name=valid&name=malicious`;
    const data = {
      name: 'legit',
      phone: '123',
      package_id: 1,
    };

    const res = await request.post(url, { data });
    expect(res.status()).not.toBe(200);
  });

  // 14. Malformed header fuzzing on booking save
  test('Malformed header fuzzing on booking save', async ({ request }) => {
    const headers = {
      'X-Custom-Header': '\n\r\nInjected-Header: injected-value',
      'Content-Type': 'application/json',
    };

    const data = { name: 'test', phone: '123', package_id: 1 };

    const res = await request.post(`${BASE}/booking/save`, { data, headers });
    expect(res.status()).not.toBe(200);
  });

});
