import { test, expect } from '@playwright/test';

test.describe('Login Interface', () => {
  test('should display login form correctly', async ({ page }) => {
    // Navigate to the actual login page
    await page.goto('/login');

    // Check if the page title/heading is visible
    await expect(page.locator('h1')).toContainText('CleanSync');
    await expect(page.locator('h2')).toContainText('Sign in to your account');

    // Check if email input field is present
    const emailInput = page.locator('#email');
    await expect(emailInput).toBeVisible();
    await expect(emailInput).toHaveAttribute('type', 'email');
    await expect(emailInput).toHaveAttribute('required', '');
    await expect(emailInput).toHaveAttribute('placeholder', 'your@email.com');

    // Check if password input field is present
    const passwordInput = page.locator('#password');
    await expect(passwordInput).toBeVisible();
    await expect(passwordInput).toHaveAttribute('type', 'password');
    await expect(passwordInput).toHaveAttribute('required', '');

    // Check if login button is present
    const loginButton = page.locator('button[type="submit"]');
    await expect(loginButton).toBeVisible();
    await expect(loginButton).toContainText('Sign in');

    // Check if register link is present (use more specific selector to avoid duplicate links)
    const registerLink = page.locator('form + p a[href="/register"]');
    await expect(registerLink).toBeVisible();
    await expect(registerLink).toContainText('Register here');
  });

  test('should show validation for empty form submission', async ({ page }) => {
    await page.goto('/login');

    // Submit the form without filling any fields
    await page.click('button[type="submit"]');

    // Check that required fields show validation (browser validation)
    const emailInput = page.locator('#email');
    const passwordInput = page.locator('#password');
    
    // Check if the inputs are marked as invalid (browser validation)
    await expect(emailInput).toBeFocused(); // Usually the first required field gets focus
  });

  test('should fill form fields correctly', async ({ page }) => {
    await page.goto('/login');

    // Fill the form with test credentials
    await page.fill('#email', 'test@example.com');
    await page.fill('#password', 'password123');

    // Verify the values were set correctly
    await expect(page.locator('#email')).toHaveValue('test@example.com');
    await expect(page.locator('#password')).toHaveValue('password123');
  });

  test('should handle form submission attempt', async ({ page }) => {
    await page.goto('/login');

    // Fill the form
    await page.fill('#email', 'test@example.com');
    await page.fill('#password', 'password123');

    // Mock API responses for predictable testing
    await page.route('**/api/auth/login', async route => {
      await route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify({
          token: 'mock-jwt-token',
          user: {
            id: 1,
            name: 'Test User',
            email: 'test@example.com',
            role: 'owner'
          }
        })
      });
    });

    // Submit the form and verify the API call was intercepted
    const [response] = await Promise.all([
      page.waitForResponse('**/api/auth/login'),
      page.click('button[type="submit"]')
    ]);

    // Verify the API call was made
    expect(response.status()).toBe(200);
  });

  test('should verify all interactive elements', async ({ page }) => {
    await page.goto('/login');

    // Test that all form elements are interactive
    const emailInput = page.locator('#email');
    const passwordInput = page.locator('#password');
    const loginButton = page.locator('button[type="submit"]');
    const registerLink = page.locator('form + p a[href="/register"]');

    // Verify elements are present and interactive
    await expect(emailInput).toBeVisible();
    await expect(passwordInput).toBeVisible();
    await expect(loginButton).toBeVisible();
    await expect(registerLink).toBeVisible();

    // Test that inputs can be filled
    await emailInput.fill('test@example.com');
    await passwordInput.fill('password123');
    await expect(emailInput).toHaveValue('test@example.com');
    await expect(passwordInput).toHaveValue('password123');

    // Test that button is clickable
    await expect(loginButton).toBeEnabled();

    // Test that register link is clickable
    await expect(registerLink).toHaveAttribute('href', '/register');
  });
});
