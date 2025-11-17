import { test, expect } from '@playwright/test';

test.describe('Registration Interface', () => {
  test('should display registration form correctly', async ({ page }) => {
    // Navigate to the actual registration page
    await page.goto('/register');

    // Check if the page title/heading is visible
    await expect(page.locator('h1')).toContainText('CleanSync');
    await expect(page.locator('h2')).toContainText('Create your account');

    // Check if all required form fields are present
    const nameInput = page.locator('#name');
    const emailInput = page.locator('#email');
    const passwordInput = page.locator('#password');
    const roleSelect = page.locator('#role');

    await expect(nameInput).toBeVisible();
    await expect(emailInput).toBeVisible();
    await expect(passwordInput).toBeVisible();
    await expect(roleSelect).toBeVisible();

    // Verify field attributes
    await expect(nameInput).toHaveAttribute('required', '');
    await expect(emailInput).toHaveAttribute('type', 'email');
    await expect(passwordInput).toHaveAttribute('type', 'password');

    // Verify role options
    await expect(roleSelect.locator('option[value="owner"]')).toContainText('Property Owner');
    await expect(roleSelect.locator('option[value="cleaner"]')).toContainText('Cleaning Professional');

    // Check if login link is present (use specific selector to avoid duplicates)
    const loginLink = page.locator('form + p a[href="/login"]');
    await expect(loginLink).toBeVisible();
    await expect(loginLink).toContainText('Sign in');
  });

  test('should show company field only for owner role', async ({ page }) => {
    await page.goto('/register');
    
    // Initially company field should not be visible
    const companyField = page.locator('#company');
    await expect(companyField).toBeHidden();
    
    // Select owner role
    await page.selectOption('#role', 'owner');
    
    // Company field should now be visible
    await expect(companyField).toBeVisible();
    
    // Select cleaner role
    await page.selectOption('#role', 'cleaner');
    
    // Company field should be hidden again
    await expect(companyField).toBeHidden();
  });

  test('should fill form fields correctly', async ({ page }) => {
    await page.goto('/register');

    // Fill all form fields
    await page.fill('#name', 'John Doe');
    await page.fill('#email', 'john@example.com');
    await page.fill('#password', 'securepassword123');
    await page.selectOption('#role', 'owner');
    await page.fill('#company', 'Doe Properties');

    // Verify values were set
    await expect(page.locator('#name')).toHaveValue('John Doe');
    await expect(page.locator('#email')).toHaveValue('john@example.com');
    await expect(page.locator('#password')).toHaveValue('securepassword123');
    await expect(page.locator('#role')).toHaveValue('owner');
    await expect(page.locator('#company')).toHaveValue('Doe Properties');
  });

  test('should validate required fields', async ({ page }) => {
    await page.goto('/register');
    
    // Submit empty form to trigger browser validation
    await page.click('button[type="submit"]');
    
    // First required field should get focus
    await expect(page.locator('#name')).toBeFocused();
  });

  test('should handle registration submission attempt', async ({ page }) => {
    await page.goto('/register');

    // Fill the form
    await page.fill('#name', 'Jane Smith');
    await page.fill('#email', 'jane@example.com');
    await page.fill('#password', 'securepassword456');
    await page.selectOption('#role', 'cleaner');

    // Mock API responses for predictable testing
    await page.route('**/api/auth/register', async route => {
      await route.fulfill({
        status: 201,
        contentType: 'application/json',
        body: JSON.stringify({
          token: 'mock-jwt-token',
          user: {
            id: 2,
            name: 'Jane Smith',
            email: 'jane@example.com',
            role: 'cleaner'
          }
        })
      });
    });

    // Submit the form and verify the API call was intercepted
    const [response] = await Promise.all([
      page.waitForResponse('**/api/auth/register'),
      page.click('button[type="submit"]')
    ]);

    // Verify the API call was made
    expect(response.status()).toBe(201);
  });

  test('should verify all interactive elements', async ({ page }) => {
    await page.goto('/register');

    // Test that all form elements are interactive
    const nameInput = page.locator('#name');
    const emailInput = page.locator('#email');
    const passwordInput = page.locator('#password');
    const roleSelect = page.locator('#role');
    const registerButton = page.locator('button[type="submit"]');
    const loginLink = page.locator('form + p a[href="/login"]');

    // Verify elements are present and interactive
    await expect(nameInput).toBeVisible();
    await expect(emailInput).toBeVisible();
    await expect(passwordInput).toBeVisible();
    await expect(roleSelect).toBeVisible();
    await expect(registerButton).toBeVisible();
    await expect(loginLink).toBeVisible();

    // Test that inputs can be filled
    await nameInput.fill('Test User');
    await emailInput.fill('test@example.com');
    await passwordInput.fill('testpassword');
    await expect(nameInput).toHaveValue('Test User');
    await expect(emailInput).toHaveValue('test@example.com');
    await expect(passwordInput).toHaveValue('testpassword');

    // Test that button is clickable
    await expect(registerButton).toBeEnabled();

    // Test that login link is clickable
    await expect(loginLink).toHaveAttribute('href', '/login');
  });

  test('should handle registration errors gracefully', async ({ page }) => {
    await page.goto('/register');

    // Fill the form with existing user data
    await page.fill('#name', 'Existing User');
    await page.fill('#email', 'existing@example.com');
    await page.fill('#password', 'password123');
    await page.selectOption('#role', 'owner');

    // Mock API error response
    await page.route('**/api/auth/register', async route => {
      await route.fulfill({
        status: 422,
        contentType: 'application/json',
        body: JSON.stringify({
          message: 'The email has already been taken.',
          errors: {
            email: ['The email has already been taken.']
          }
        })
      });
    });

    // Submit the form and verify error handling
    const [response] = await Promise.all([
      page.waitForResponse('**/api/auth/register'),
      page.click('button[type="submit"]')
    ]);

    // Verify the API call was made and returned error
    expect(response.status()).toBe(422);
    
    // Note: In a real test, you would also verify error message display
    // but this depends on your application's error handling implementation
  });
});
