# CleanSync - E2E Testing Best Practices

## Lessons Learned from Login Test Setup

Based on the experience setting up and fixing the login interface E2E tests, here are the key lessons and best practices to follow when writing new tests.

## Critical Mistakes to Avoid

### ❌ DON'T: Use Static HTML for Real E2E Testing
```javascript
// BAD - This is component testing, not real E2E
const loginPageHTML = `...`;
await page.setContent(loginPageHTML);
```

### ✅ DO: Test the Actual Running Application
```javascript
// GOOD - Real E2E testing with actual application
await page.goto('/login');
```

### ❌ DON'T: Use Generic Selectors That Match Multiple Elements
```javascript
// BAD - May match duplicate elements on page
const registerLink = page.locator('a[href="/register"]');
```

### ✅ DO: Use Specific Selectors to Avoid Duplicate Matches
```javascript
// GOOD - Target specific element context
const registerLink = page.locator('form + p a[href="/register"]');
```

### ❌ DON'T: Assume Default Port Configuration
```javascript
// BAD - May use wrong port if app runs on different port
baseURL: 'http://localhost:3000'
```

### ✅ DO: Verify and Configure Correct Port
```javascript
// GOOD - Use the actual port your app runs on
baseURL: 'http://localhost:8080'
```

## Best Practices for Writing E2E Tests

### 1. Test the Actual Running Application
```javascript
// Navigate to real application pages
test('should test login functionality', async ({ page }) => {
  await page.goto('/login');
  
  // Test real application behavior
  await page.fill('#email', 'test@example.com');
  await page.fill('#password', 'password123');
  
  // Mock API for predictable testing
  await page.route('**/api/auth/login', async route => {
    await route.fulfill({
      status: 200,
      body: JSON.stringify({ token: 'mock-token', user: { role: 'owner' } })
    });
  });
  
  await page.click('button[type="submit"]');
});
```

### 2. Use Specific Selectors to Avoid Duplicate Matches
```javascript
// BAD - May match multiple elements
const registerLink = page.locator('a[href="/register"]');

// GOOD - Target specific context
const registerLink = page.locator('form + p a[href="/register"]');
const registerLink = page.getByRole('link', { name: 'Register here' });
```

### 3. Configure Correct Base URL
```javascript
// In playwright.config.js
use: {
  baseURL: 'http://localhost:8080', // Your actual app port
}
```

### 4. Mock API Responses for Predictable Testing
```javascript
test('should handle successful login', async ({ page }) => {
  await page.goto('/login');
  
  // Mock API response
  await page.route('**/api/auth/login', async route => {
    await route.fulfill({
      status: 200,
      contentType: 'application/json',
      body: JSON.stringify({
        token: 'mock-jwt-token',
        user: { id: 1, name: 'Test User', role: 'owner' }
      })
    });
  });
  
  // Test the actual user flow
  await page.fill('#email', 'test@example.com');
  await page.fill('#password', 'password123');
  await page.click('button[type="submit"]');
  
  // Verify API call was made
  const response = await page.waitForResponse('**/api/auth/login');
  expect(response.status()).toBe(200);
});
```

### 5. Test Real User Flows
- ✅ Page navigation and routing
- ✅ Form submission with API calls
- ✅ Authentication flows
- ✅ Error handling
- ✅ User interface interactions

### 6. Structure Tests for Readability
```javascript
test.describe('Login Interface', () => {
  test('should display login form correctly', async ({ page }) => {
    // Arrange
    await page.goto('/login');
    
    // Act & Assert
    await expect(page.locator('h1')).toContainText('CleanSync');
    await expect(page.locator('#email')).toBeVisible();
    await expect(page.locator('#password')).toBeVisible();
  });
  
  test('should handle successful login', async ({ page }) => {
    // Arrange
    await page.goto('/login');
    await page.route('**/api/auth/login', route => route.fulfill({ status: 200 }));
    
    // Act
    await page.fill('#email', 'test@example.com');
    await page.fill('#password', 'password123');
    await page.click('button[type="submit"]');
    
    // Assert
    const response = await page.waitForResponse('**/api/auth/login');
    expect(response.status()).toBe(200);
  });
});
```

## Test Templates for Common Scenarios

### Form Component Test Template
```javascript
import { test, expect } from '@playwright/test';

const formHTML = `
  <form>
    <input id="name" type="text" required />
    <input id="email" type="email" required />
    <button type="submit">Submit</button>
  </form>
`;

test.describe('Form Component', () => {
  test('should display form elements', async ({ page }) => {
    await page.setContent(formHTML);
    
    const nameInput = page.locator('#name');
    const emailInput = page.locator('#email');
    const submitButton = page.locator('button[type="submit"]');
    
    await expect(nameInput).toBeVisible();
    await expect(emailInput).toBeVisible();
    await expect(submitButton).toBeVisible();
  });
  
  test('should fill form fields', async ({ page }) => {
    await page.setContent(formHTML);
    
    await page.fill('#name', 'John Doe');
    await page.fill('#email', 'john@example.com');
    
    await expect(page.locator('#name')).toHaveValue('John Doe');
    await expect(page.locator('#email')).toHaveValue('john@example.com');
  });
});
```

### Interactive Component Test Template
```javascript
import { test, expect } from '@playwright/test';

const interactiveHTML = `
  <div>
    <button id="toggle">Toggle</button>
    <div id="content" style="display: none;">Content</div>
  </div>
`;

test.describe('Interactive Component', () => {
  test('should toggle content visibility', async ({ page }) => {
    await page.setContent(interactiveHTML);
    
    const toggleButton = page.locator('#toggle');
    const content = page.locator('#content');
    
    await expect(content).toBeHidden();
    await toggleButton.click();
    // Note: For dynamic behavior, you'd need JavaScript in your HTML
  });
});
```

## When to Use Real E2E Testing vs Component Testing

### Use Real E2E Testing (With Running Server):
- Testing complete user flows and journeys
- Testing authentication and authorization flows
- Testing API integrations and data persistence
- Testing navigation and routing between pages
- Testing real application behavior with Vue.js reactivity
- Testing error handling and user feedback

### Use Component Testing (Static HTML):
- Testing individual UI components in isolation
- Testing form validation logic
- Testing specific UI element interactions
- Quick development and debugging of components
- Testing without server dependencies

## Debugging Tips for Real E2E Tests

### 1. Check Application is Running
```javascript
// Verify the app is accessible before testing
await page.goto('/');
await expect(page.locator('body')).toBeVisible();
```

### 2. Handle Duplicate Element Selectors
```javascript
// Use specific selectors to avoid "strict mode violation"
const specificLink = page.locator('form + p a[href="/register"]');
const roleBasedLink = page.getByRole('link', { name: 'Register here' });
```

### 3. Mock APIs for Predictable Testing
```javascript
// Mock API responses to test specific scenarios
await page.route('**/api/auth/login', async route => {
  await route.fulfill({
    status: 401,
    body: JSON.stringify({ message: 'Invalid credentials' })
  });
});
```

### 4. Verify Port Configuration
```javascript
// Ensure playwright.config.js uses correct port
baseURL: 'http://localhost:8080' // Your actual app port
```

## Common Error Patterns and Solutions

### Error: "net::ERR_CONNECTION_REFUSED"
**Cause**: Application server not running or wrong port
**Solution**: Start development server and verify port in playwright.config.js

### Error: "strict mode violation: resolved to 2 elements"
**Cause**: Generic selector matches multiple elements
**Solution**: Use more specific selectors with context or use getByRole

### Error: "Test timeout exceeded"
**Cause**: Waiting for API calls that never complete
**Solution**: Mock API responses or add proper timeouts

### Error: "Navigation timeout"
**Cause**: Application not responding or wrong base URL
**Solution**: Verify application is running and base URL is correct

## Summary

1. **Test real applications** - Use `page.goto()` to test actual running app
2. **Use specific selectors** - Avoid generic selectors that match multiple elements
3. **Configure correct ports** - Update baseURL in playwright.config.js
4. **Mock APIs for control** - Use route interception for predictable testing
5. **Test complete flows** - Include navigation, API calls, and user interactions
6. **Handle real scenarios** - Test authentication, error handling, and user journeys

Following these practices will help you write reliable, maintainable E2E tests that accurately test your real application behavior.
