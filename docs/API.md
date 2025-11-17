# CleanSync API Documentation

## Base URL
`http://localhost/api`

## Authentication
All endpoints except `/auth/register` and `/auth/login` require a Bearer token in the `Authorization` header:
```
Authorization: Bearer <token>
```

---

## Authentication Endpoints

### POST /auth/register
Register a new user (owner or cleaner).

**Request:**
```json
{
  "email": "user@example.com",
  "password": "SecurePassword123!",
  "name": "John Doe",
  "phone": "+1-555-0100",
  "role": "owner",
  "company_name": "My Properties LLC",
  "timezone": "America/New_York"
}
```

**Response (201):**
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "email": "user@example.com",
    "name": "John Doe",
    "role": "owner",
    "subscription_plan_id": null,
    "subscription_expires_at": null,
    "owner_profile": {
      "company_name": "My Properties LLC",
      "timezone": "America/New_York"
    }
  },
  "token": "1|3Dz..."
}
```

### POST /auth/login
Login and get authentication token.

**Request:**
```json
{
  "email": "user@example.com",
  "password": "SecurePassword123!"
}
```

**Response (200):**
```json
{
  "message": "Login successful",
  "user": { /* user object */ },
  "token": "1|3Dz..."
}
```

### POST /auth/logout
Logout and invalidate current token.

**Response (200):**
```json
{
  "message": "Logged out successfully"
}
```

### GET /auth/user
Get currently authenticated user's details.

**Response (200):**
```json
{
  "user": { /* user object with roles */ }
}
```

---

## Owner Unit Management

### GET /api/owners/{owner_id}/units
List all units owned by a specific owner.

**Query Parameters:**
- `page` (optional): Pagination (default: 1)
- `per_page` (optional): Items per page (default: 15)

**Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "owner_id": 1,
      "name": "Downtown Studio",
      "full_address": "123 Main St, NYC, NY 10001",
      "unit_code": "DT-001",
      "default_rate": 75.00,
      "typical_duration_minutes": 120,
      "notes": "Glass door entry",
      "active_flag": true,
      "created_at": "2024-11-17T10:00:00Z"
    }
  ],
  "meta": { "current_page": 1, "total": 10 }
}
```

### POST /api/owners/{owner_id}/units
Create a new unit.

**Request:**
```json
{
  "name": "Uptown 2-Bedroom",
  "full_address": "456 Park Ave, NYC, NY 10022",
  "unit_code": "UP-002",
  "photos": null,
  "default_rate": 120.00,
  "typical_duration_minutes": 180,
  "notes": "Key safe behind planter"
}
```

**Response (201):**
```json
{
  "id": 2,
  "owner_id": 1,
  "name": "Uptown 2-Bedroom",
  "full_address": "456 Park Ave, NYC, NY 10022",
  "unit_code": "UP-002",
  "default_rate": 120.00,
  "typical_duration_minutes": 180,
  "active_flag": true
}
```

### PUT /api/units/{unit_id}
Update a unit.

**Request:**
```json
{
  "default_rate": 130.00,
  "notes": "Updated access instructions"
}
```

**Response (200):**
```json
{ /* updated unit */ }
```

### DELETE /api/units/{unit_id}
Deactivate a unit (soft delete).

**Response (200):**
```json
{
  "message": "Unit deactivated"
}
```

---

## Cleaning Requests

### POST /api/owners/{owner_id}/requests
Create a new cleaning request.

**Request:**
```json
{
  "unit_id": 1,
  "requested_start": "2024-11-20T10:00:00",
  "requested_end": "2024-11-20T13:00:00",
  "offered_amount": 100.00,
  "currency": "USD",
  "instructions": "Please change all linens",
  "tags": ["turnover", "deep_clean"]
}
```

**Response (201):**
```json
{
  "id": 5,
  "unit_id": 1,
  "owner_id": 1,
  "requested_start": "2024-11-20T10:00:00Z",
  "requested_end": "2024-11-20T13:00:00Z",
  "offered_amount": 100.00,
  "currency": "USD",
  "instructions": "Please change all linens",
  "tags": ["turnover", "deep_clean"],
  "status": "open",
  "assigned_cleaner_id": null,
  "unit": { /* unit details */ }
}
```

### GET /api/owners/{owner_id}/requests
List owner's cleaning requests.

**Response (200):**
```json
{
  "data": [
    { /* cleaning request objects */ }
  ]
}
```

### GET /api/requests/open
Browse open cleaning requests (cleaners only).

**Query Parameters:**
- `date_from` (optional): Filter by start date (ISO 8601)
- `date_to` (optional): Filter by end date (ISO 8601)
- `min_pay` (optional): Minimum offered amount
- `max_pay` (optional): Maximum offered amount
- `page` (optional): Pagination

**Response (200):**
```json
{
  "data": [
    { /* open cleaning requests */ }
  ]
}
```

### GET /api/requests/{request_id}
Get details of a specific cleaning request.

**Response (200):**
```json
{
  "id": 5,
  "unit": { /* unit details */ },
  "owner": { /* owner user details */ },
  "assigned_cleaner": null or { /* cleaner user details */ }
}
```

### POST /api/requests/{request_id}/accept
Accept a cleaning request (cleaner only). Uses atomic transaction to prevent race conditions.

**Response (200):**
```json
{
  "id": 5,
  "status": "assigned",
  "assigned_cleaner_id": 3,
  "unit": { /* unit details */ },
  "assigned_cleaner": { /* cleaner user details */ }
}
```

**Response (409):**
```json
{
  "message": "Request is no longer available"
}
```

### POST /api/requests/{request_id}/decline
Decline a cleaning request (cleaner only).

**Response (200):**
```json
{
  "message": "Request declined",
  "request": { /* request details */ }
}
```

### POST /api/requests/{request_id}/complete
Mark cleaning request as completed (assigned cleaner only).

**Response (200):**
```json
{ /* updated request */ }
```

### POST /api/requests/{request_id}/verify
Verify completion (owner only).

**Response (200):**
```json
{
  "message": "Completion verified",
  "request": { /* request details */ }
}
```

---

## Messaging

### POST /api/threads
Create or get message thread for a cleaning request.

**Request:**
```json
{
  "cleaning_request_id": 5
}
```

**Response (200):**
```json
{
  "id": 2,
  "cleaning_request_id": 5,
  "owner_id": 1,
  "cleaner_id": 3,
  "created_at": "2024-11-17T10:00:00Z"
}
```

### GET /api/threads/{thread_id}/messages
Get all messages in a thread.

**Response (200):**
```json
{
  "thread": { /* thread details */ },
  "messages": [
    {
      "id": 1,
      "thread_id": 2,
      "sender_user_id": 1,
      "content": "When can you start?",
      "read_flag": true,
      "created_at": "2024-11-17T10:00:00Z",
      "sender": { /* sender user details */ }
    }
  ]
}
```

### POST /api/threads/{thread_id}/messages
Send a message in a thread.

**Request:**
```json
{
  "content": "I can start at 2 PM"
}
```

**Response (201):**
```json
{
  "id": 2,
  "thread_id": 2,
  "sender_user_id": 3,
  "content": "I can start at 2 PM",
  "read_flag": false,
  "created_at": "2024-11-17T10:15:00Z",
  "sender": { /* sender user details */ }
}
```

---

## Subscription Plans

### GET /api/plans
List all subscription plans, optionally filtered by role.

**Query Parameters:**
- `role` (optional): Filter by 'owner' or 'cleaner'

**Response (200):**
```json
[
  {
    "id": 1,
    "name": "Basic",
    "monthly_price": "29.99",
    "features": ["create_units", "create_requests", "messaging"],
    "max_units": 5,
    "max_active_tasks": 20,
    "role": "owner",
    "created_at": "2024-11-17T10:00:00Z"
  }
]
```

### POST /api/users/{user_id}/subscribe
Subscribe a user to a plan.

**Request:**
```json
{
  "plan_id": 1,
  "months": 1
}
```

**Response (200):**
```json
{
  "message": "Subscription updated successfully",
  "user": { /* updated user with subscription */ },
  "expires_at": "2024-12-17T10:00:00Z"
}
```

---

## Reporting and Totals

### GET /api/owners/{owner_id}/totals
Get owner's outstanding totals per cleaner.

**Response (200):**
```json
{
  "per_cleaner_totals": [
    {
      "assigned_cleaner_id": 3,
      "total_owed": 250.00,
      "currency": "USD",
      "assigned_cleaner": { /* cleaner user details */ }
    }
  ],
  "total_outstanding": 500.00,
  "currency": "USD"
}
```

### GET /api/cleaners/{cleaner_id}/totals
Get cleaner's totals per owner.

**Response (200):**
```json
{
  "per_owner_totals": [
    {
      "owner_id": 1,
      "total_owed": 250.00,
      "currency": "USD",
      "owner": { /* owner user details */ }
    }
  ],
  "total_earnings": 500.00,
  "currency": "USD"
}
```

---

## Error Responses

### 401 Unauthorized
```json
{
  "message": "Unauthenticated"
}
```

### 403 Forbidden
```json
{
  "message": "Unauthorized"
}
```

### 404 Not Found
```json
{
  "message": "Not found"
}
```

### 422 Unprocessable Entity
```json
{
  "message": "Validation failed",
  "errors": {
    "email": ["The email must be a valid email address"]
  }
}
```

### 429 Too Many Requests
```json
{
  "message": "Too many requests"
}
```

---

## Rate Limiting
API endpoints are rate limited to prevent abuse. Current limits:
- Unauthenticated requests: 60 per minute
- Authenticated requests: 300 per minute
- Critical endpoints (accept request): 30 per minute per user

---

## Pagination
Endpoints that return lists support pagination:

**Query Parameters:**
- `page`: Page number (default: 1)
- `per_page`: Items per page (default: 15)

**Response includes metadata:**
```json
{
  "data": [ /* items */ ],
  "meta": {
    "current_page": 1,
    "total": 100,
    "per_page": 15,
    "last_page": 7
  }
}
```

---

## Status Codes

- `200 OK` - Successful GET, PUT, DELETE
- `201 Created` - Successful POST (resource created)
- `204 No Content` - Successful DELETE (no response body)
- `400 Bad Request` - Invalid request format
- `401 Unauthorized` - Missing or invalid authentication
- `403 Forbidden` - Authenticated but not authorized
- `404 Not Found` - Resource not found
- `422 Unprocessable Entity` - Validation failed
- `429 Too Many Requests` - Rate limit exceeded
- `500 Internal Server Error` - Server error

---

## Example Workflows

### Owner Creates Request Workflow
1. POST `/api/owners/{owner_id}/units` - Create a unit
2. POST `/api/owners/{owner_id}/requests` - Create cleaning request
3. GET `/api/owners/{owner_id}/requests` - View own requests
4. GET `/api/owners/{owner_id}/totals` - View outstanding balances

### Cleaner Accepts Job Workflow
1. GET `/api/requests/open` - Browse open requests
2. GET `/api/requests/{request_id}` - View request details
3. POST `/api/requests/{request_id}/accept` - Accept request (atomic)
4. POST `/api/threads` - Create message thread
5. POST `/api/threads/{thread_id}/messages` - Send message
6. POST `/api/requests/{request_id}/complete` - Mark complete

### Messaging Workflow
1. POST `/api/threads` - Ensure thread exists
2. GET `/api/threads/{thread_id}/messages` - Fetch messages
3. POST `/api/threads/{thread_id}/messages` - Send message
4. Messages between owner and assigned cleaner only

---

## Notes
- All timestamps are in ISO 8601 format (UTC)
- Currency codes follow ISO 4217 standard
- Latitude/longitude use WGS84 (EPSG:4326)
- All passwords must be at least 8 characters with mixed case and numbers
- Request start/end times must be in the future
- Atomic assignment prevents duplicate acceptance of same request
