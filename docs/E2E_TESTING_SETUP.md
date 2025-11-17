# CleanSync - E2E Testing Setup with Playwright

## Overview

This document describes the E2E (End-to-End) testing setup for the CleanSync application using Playwright. The setup includes comprehensive tests for the login interface and can be extended to cover other parts of the application.

## Setup

### Prerequisites
- Node.js (already installed)
- Playwright browsers (automatically installed)

### Installation
The E2E testing setup has been configured with:
- Playwright test runner
- Configuration for multiple browsers (Chromium, Firefox, WebKit)
- Test directory structure
- Mock API responses for testing

## Test Structure

### Test Files
- `tests/e2e/login.spec.js` - Tests for the login interface

### Test Scenarios Covered

#### Login Interface Tests
1. **Form Display** - Verifies all form elements are present and correctly configured
2. **Form Validation** - Tests browser validation for required fields
3. **Error Handling** - Tests error message display for invalid credentials
4. **Successful Login** - Tests successful login flow with mocked API responses
5. **Navigation** - Tests navigation to registration page

## Running Tests

### Available Commands

```bash
# Run all E2E tests (headless)
npm run test:e2e

# Run tests in headed mode (visible browser)
npm run test:e2e:headed

# Run tests with Playwright UI
npm run test:e2e:ui

# Run tests in debug mode
npm run test:e2e:debug

# Show test report
npm run test:e2e:report
```

### Test Configuration

The Playwright configuration (`playwright.config.js`) includes:
- Base URL: `http://localhost:3000` (for when the dev server is running)
- Single browser testing (Chromium) for faster execution
- HTML reporter
- Trace collection for failed tests
- Manual server startup (server must be started separately)

## Test Features

### Mock API Responses
The tests use Playwright's route interception to mock API responses:
- Failed login attempts (401 responses)
- Successful login with role-based redirection
- User data retrieval

### Selector Strategy
Tests use semantic selectors:
- `#email` - Email input field
- `#password` - Password input field
- `button[type="submit"]` - Login button
- `a[href="/register"]` - Register link
- CSS classes for error messages (`.bg-red-50`, `.text-red-700`)

### Assertions
Comprehensive assertions verify:
- Element visibility and attributes
- Text content
- URL navigation
- Form validation states

## Extending the Tests

### Adding New Test Files
1. Create new test files in `tests/e2e/` directory
2. Follow the existing pattern using `test.describe()` and `test()`
3. Use page mocking for API calls
4. Add comprehensive assertions

### Testing Other Features
- Dashboard navigation
- Role-based access control
- Subscription flows
- Messaging system
- Cleaning request management

## Best Practices

1. **Mock External Dependencies** - Always mock API calls to ensure test reliability
2. **Use Semantic Selectors** - Prefer IDs and semantic attributes over CSS classes
3. **Test User Journeys** - Focus on complete user workflows
4. **Isolate Tests** - Each test should be independent and not rely on others
5. **Handle Async Operations** - Use proper waiting for navigation and API calls

## Troubleshooting

### Common Issues

1. **Tests failing due to missing elements**
   - Verify selectors match the actual HTML structure
   - Check if the development server is running

2. **API mocking not working**
   - Ensure route patterns match actual API endpoints
   - Check network tab in browser dev tools

3. **Navigation timeouts**
   - Increase timeout values if needed
   - Verify the application is properly responding

### Debugging
- Use `npm run test:e2e:debug` for step-by-step debugging
- Check Playwright trace files for detailed execution information
- Use browser dev tools during headed mode execution

## Next Steps

1. Add tests for registration flow
2. Test dashboard functionality for different user roles
3. Implement tests for subscription management
4. Add tests for messaging and cleaning request features
5. Set up CI/CD integration for automated testing

This E2E testing setup provides a solid foundation for ensuring the reliability and quality of the CleanSync application.
