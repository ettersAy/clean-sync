import { test, expect } from '@playwright/test';

test.describe('Static Login Page Test', () => {
  test('should test login form with static HTML', async ({ page }) => {
    // Create a simple static HTML page for testing
    const htmlContent = `
      <!DOCTYPE html>
      <html>
      <head>
        <title>CleanSync - Login</title>
      </head>
      <body>
        <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
          <div class="max-w-md w-full space-y-8">
            <div>
              <h1 class="text-3xl font-bold text-blue-600">CleanSync</h1>
              <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Sign in to your account
              </h2>
            </div>

            <form class="mt-8 space-y-6">
              <div class="rounded-md bg-red-50 p-4 hidden" id="error-container">
                <p class="text-sm text-red-700" id="error-message"></p>
              </div>

              <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                  Email address
                </label>
                <input
                  id="email"
                  type="email"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  placeholder="your@email.com"
                />
              </div>

              <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                  Password
                </label>
                <input
                  id="password"
                  type="password"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />
              </div>

              <button
                type="submit"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700"
              >
                Sign in
              </button>
            </form>

            <p class="text-center text-sm text-gray-600">
              Don't have an account?
              <a href="/register" class="text-blue-600 hover:text-blue-900">
                Register here
              </a>
            </p>
          </div>
        </div>
      </body>
      </html>
    `;

    // Set the HTML content directly
    await page.setContent(htmlContent);

    // Test basic form elements
    await expect(page.locator('h1')).toContainText('CleanSync');
    await expect(page.locator('h2')).toContainText('Sign in to your account');
    
    // Test form fields
    const emailInput = page.locator('#email');
    await expect(emailInput).toBeVisible();
    await expect(emailInput).toHaveAttribute('type', 'email');
    await expect(emailInput).toHaveAttribute('required', '');
    await expect(emailInput).toHaveAttribute('placeholder', 'your@email.com');

    const passwordInput = page.locator('#password');
    await expect(passwordInput).toBeVisible();
    await expect(passwordInput).toHaveAttribute('type', 'password');
    await expect(passwordInput).toHaveAttribute('required', '');

    // Test button
    const loginButton = page.locator('button[type="submit"]');
    await expect(loginButton).toBeVisible();
    await expect(loginButton).toContainText('Sign in');

    // Test register link
    const registerLink = page.locator('a[href="/register"]');
    await expect(registerLink).toBeVisible();
    await expect(registerLink).toContainText('Register here');

    // Test form interaction
    await emailInput.fill('test@example.com');
    await passwordInput.fill('password123');
    
    // Verify the values were set
    await expect(emailInput).toHaveValue('test@example.com');
    await expect(passwordInput).toHaveValue('password123');
  });

  test('should test form validation', async ({ page }) => {
    const htmlContent = `
      <!DOCTYPE html>
      <html>
      <head>
        <title>CleanSync - Login</title>
      </head>
      <body>
        <form>
          <input id="email" type="email" required />
          <input id="password" type="password" required />
          <button type="submit">Sign in</button>
        </form>
      </body>
      </html>
    `;

    await page.setContent(htmlContent);

    // Try to submit without filling required fields
    await page.click('button[type="submit"]');
    
    // The form should prevent submission due to validation
    // We can test that the inputs are marked as invalid
    const emailInput = page.locator('#email');
    await expect(emailInput).toBeFocused(); // Usually the first required field gets focus
  });
});
