# CleanSync Database Schema

## Overview
The CleanSync database uses MySQL 8.0 with InnoDB storage engine. All tables include proper indexes, constraints, and relationships for optimal query performance.

---

## Tables

### users
Stores user accounts for owners, cleaners, and admins.

| Column | Type | Constraints | Notes |
|--------|------|-----------|-------|
| id | bigint | PK, auto_increment | |
| email | varchar(255) | UNIQUE, NOT NULL | |
| email_verified_at | timestamp | nullable | For future email verification |
| password | varchar(255) | NOT NULL | Bcrypt hashed |
| name | varchar(255) | NOT NULL | Full name |
| phone | varchar(20) | nullable | Contact number |
| role | enum('owner','cleaner','admin') | NOT NULL | User role |
| subscription_plan_id | bigint | FK, nullable | References subscription_plans |
| subscription_expires_at | timestamp | nullable | Plan expiration date |
| profile_meta | json | nullable | Additional profile data |
| remember_token | varchar(100) | nullable | For remember-me functionality |
| created_at | timestamp | NOT NULL | |
| updated_at | timestamp | NOT NULL | |

**Indexes:**
- PK on id
- UNIQUE on email
- INDEX on role
- INDEX on subscription_expires_at
- FK on subscription_plan_id

---

### owner_profiles
Extended profile information for owner users.

| Column | Type | Constraints | Notes |
|--------|------|-----------|-------|
| id | bigint | PK, auto_increment | |
| user_id | bigint | FK, UNIQUE, NOT NULL | References users |
| company_name | varchar(255) | nullable | Business name |
| default_currency | varchar(3) | default:'USD' | ISO 4217 code |
| timezone | varchar(255) | default:'UTC' | IANA timezone |
| created_at | timestamp | NOT NULL | |
| updated_at | timestamp | NOT NULL | |

**Indexes:**
- PK on id
- UNIQUE FK on user_id

---

### cleaner_profiles
Extended profile information for cleaner users.

| Column | Type | Constraints | Notes |
|--------|------|-----------|-------|
| id | bigint | PK, auto_increment | |
| user_id | bigint | FK, UNIQUE, NOT NULL | References users |
| base_location_lat | decimal(10,8) | nullable | Latitude (-90 to 90) |
| base_location_lng | decimal(11,8) | nullable | Longitude (-180 to 180) |
| service_area_geo | json | nullable | GeoJSON polygon/radius |
| availability | json | nullable | Weekly availability schedule |
| skills_tags | json | nullable | Array of skill tags |
| created_at | timestamp | NOT NULL | |
| updated_at | timestamp | NOT NULL | |

**Indexes:**
- PK on id
- UNIQUE FK on user_id
- SPATIAL on (base_location_lat, base_location_lng)

**Example JSON fields:**
```json
// service_area_geo
{
  "type": "Point",
  "coordinates": [-74.0060, 40.7128],
  "radius_km": 5
}

// availability (day: boolean)
{
  "monday": true,
  "tuesday": true,
  "wednesday": true,
  "thursday": true,
  "friday": true,
  "saturday": false,
  "sunday": false
}

// skills_tags
["turnover", "deep_clean", "linens", "eco_friendly"]
```

---

### subscription_plans
Available subscription tier plans.

| Column | Type | Constraints | Notes |
|--------|------|-----------|-------|
| id | bigint | PK, auto_increment | |
| name | varchar(255) | NOT NULL | Plan name |
| monthly_price | decimal(10,2) | NOT NULL | Monthly cost |
| features | json | nullable | Array of feature flags |
| max_units | int | nullable | Max units for owners |
| max_active_tasks | int | nullable | Max active tasks/requests |
| role | enum('owner','cleaner') | NOT NULL | Applicable role |
| created_at | timestamp | NOT NULL | |
| updated_at | timestamp | NOT NULL | |

**Indexes:**
- PK on id
- UNIQUE on (name, role)

**Example features array:**
```json
["create_units", "create_requests", "messaging", "analytics", "api_access"]
```

---

### units
Property units managed by owners.

| Column | Type | Constraints | Notes |
|--------|------|-----------|-------|
| id | bigint | PK, auto_increment | |
| owner_id | bigint | FK, NOT NULL | References users |
| name | varchar(255) | NOT NULL | Unit display name |
| full_address | varchar(500) | NOT NULL | Complete address |
| unit_code | varchar(50) | NOT NULL | Owner-specific unit code |
| photos | json | nullable | Array of photo URLs/data |
| default_rate | decimal(10,2) | NOT NULL | Default cleaning rate |
| typical_duration_minutes | int | nullable | Expected cleaning time |
| notes | text | nullable | Access instructions, etc |
| active_flag | boolean | default:true | Soft delete flag |
| created_at | timestamp | NOT NULL | |
| updated_at | timestamp | NOT NULL | |

**Indexes:**
- PK on id
- FK + UNIQUE on (owner_id, unit_code)
- INDEX on active_flag
- INDEX on owner_id

**Constraints:**
- Unique constraint on owner_id + unit_code prevents duplicate codes per owner

---

### cleaning_requests
Cleaning job requests created by owners.

| Column | Type | Constraints | Notes |
|--------|------|-----------|-------|
| id | bigint | PK, auto_increment | |
| unit_id | bigint | FK, NOT NULL | References units |
| owner_id | bigint | FK, NOT NULL | References users (owner) |
| requested_start | datetime | NOT NULL | Earliest cleaning time |
| requested_end | datetime | NOT NULL | Latest cleaning completion |
| offered_amount | decimal(10,2) | NOT NULL | Payment offered |
| currency | varchar(3) | default:'USD' | ISO 4217 code |
| instructions | text | nullable | Special instructions |
| tags | json | nullable | Array of service tags |
| status | enum | default:'open' | open/assigned/completed/cancelled |
| assigned_cleaner_id | bigint | FK, nullable | References users (cleaner) |
| created_at | timestamp | NOT NULL | |
| updated_at | timestamp | NOT NULL | |

**Indexes:**
- PK on id
- FK on unit_id
- FK on owner_id
- FK on assigned_cleaner_id
- INDEX on status
- INDEX on requested_start
- COMPOSITE INDEX on (status, requested_start)

**Status Enum Values:**
- `open` - Available for cleaners to accept
- `assigned` - Assigned to a cleaner, in progress
- `completed` - Completed by cleaner
- `cancelled` - Cancelled by owner

---

### message_threads
Conversation threads between owner and assigned cleaner per request.

| Column | Type | Constraints | Notes |
|--------|------|-----------|-------|
| id | bigint | PK, auto_increment | |
| cleaning_request_id | bigint | FK, UNIQUE, NOT NULL | References cleaning_requests |
| owner_id | bigint | FK, NOT NULL | References users (owner) |
| cleaner_id | bigint | FK, NOT NULL | References users (cleaner) |
| created_at | timestamp | NOT NULL | |
| updated_at | timestamp | NOT NULL | |

**Indexes:**
- PK on id
- UNIQUE FK on cleaning_request_id
- FK on owner_id
- FK on cleaner_id

**Notes:**
- One thread per cleaning request (1:1 relationship)
- Only created after cleaner accepts request

---

### messages
Individual messages within threads.

| Column | Type | Constraints | Notes |
|--------|------|-----------|-------|
| id | bigint | PK, auto_increment | |
| thread_id | bigint | FK, NOT NULL | References message_threads |
| sender_user_id | bigint | FK, NOT NULL | References users |
| content | text | NOT NULL | Message text |
| read_flag | boolean | default:false | Read status |
| created_at | timestamp | NOT NULL, useCurrent | Immutable |

**Indexes:**
- PK on id
- FK on thread_id
- FK on sender_user_id
- INDEX on read_flag
- COMPOSITE INDEX on (thread_id, read_flag)

**Notes:**
- No updated_at (immutable messages)
- Message order determined by created_at ascending

---

### audit_logs
System audit trail for important actions.

| Column | Type | Constraints | Notes |
|--------|------|-----------|-------|
| id | bigint | PK, auto_increment | |
| actor_user_id | bigint | FK, nullable | References users |
| action_type | varchar(255) | NOT NULL | Action identifier |
| payload | json | nullable | Action data |
| auditable_type | varchar(255) | NOT NULL | Polymorphic type |
| auditable_id | bigint | NOT NULL | Polymorphic ID |
| created_at | timestamp | NOT NULL, useCurrent | Immutable |

**Indexes:**
- PK on id
- INDEX on action_type
- INDEX on actor_user_id
- COMPOSITE INDEX on (auditable_type, auditable_id)
- INDEX on created_at

**Supported action_type values:**
- cleaning_request_created
- cleaning_request_accepted
- cleaning_request_declined
- cleaning_request_completed
- cleaning_request_verified
- unit_created
- unit_updated
- user_registered
- subscription_changed

---

## Relationships

### User Relationships
```
User
  ├─ hasOne(OwnerProfile)
  ├─ hasOne(CleanerProfile)
  ├─ belongsTo(SubscriptionPlan)
  └─ hasMany(Message) [as sender]
```

### Unit Relationships
```
Unit
  ├─ belongsTo(User) [as owner]
  └─ hasMany(CleaningRequest)
```

### CleaningRequest Relationships
```
CleaningRequest
  ├─ belongsTo(Unit)
  ├─ belongsTo(User) [as owner]
  ├─ belongsTo(User) [as assignedCleaner]
  ├─ hasOne(MessageThread)
  └─ morphMany(AuditLog)
```

### MessageThread Relationships
```
MessageThread
  ├─ belongsTo(CleaningRequest)
  ├─ belongsTo(User) [as owner]
  ├─ belongsTo(User) [as cleaner]
  └─ hasMany(Message)
```

### Message Relationships
```
Message
  ├─ belongsTo(MessageThread)
  └─ belongsTo(User) [as sender]
```

---

## Concurrency & Locking

### Atomic Assignment
The request acceptance endpoint uses row-level locking to prevent race conditions:

```sql
SELECT * FROM cleaning_requests WHERE id = ? FOR UPDATE;
-- Check status is 'open'
-- Update status to 'assigned' and assign cleaner_id
-- Create message_thread
```

This ensures only one cleaner can successfully accept a request.

---

## Migrations
Migrations run in order by timestamp prefix:
1. `0001_01_01_000000_create_users_table` - Users table
2. `0001_01_01_000001_create_subscription_plans_table` - Subscription plans
3. `0001_01_01_000002_create_owner_profiles_table` - Owner profiles
4. `0001_01_01_000003_create_cleaner_profiles_table` - Cleaner profiles
5. `0001_01_01_000004_create_units_table` - Units
6. `0001_01_01_000005_create_cleaning_requests_table` - Cleaning requests
7. `0001_01_01_000006_create_message_threads_table` - Message threads
8. `0001_01_01_000007_create_messages_table` - Messages
9. `0001_01_01_000008_create_audit_logs_table` - Audit logs

All migrations include `up()` and `down()` methods for reversibility.

---

## Performance Considerations

### Query Optimization
- **Open Requests Query**: Combined index on (status, requested_start) enables fast filtering
- **User Requests**: FK index on owner_id and status enables fast listing
- **Cleaner Earnings**: Composite query groups by owner_id efficiently
- **Message Thread Queries**: Unique FK on cleaning_request_id prevents duplicates and enables quick lookup

### Indexing Strategy
- Foreign key columns always indexed
- Frequently filtered columns (status, role, dates) indexed
- Composite indexes created for common WHERE + ORDER BY combinations
- Spatial index on cleaner location for future geolocation queries

### Soft Deletes
- Units use `active_flag` instead of hard delete for referential integrity
- Audit logs are immutable (no deletes)
- Messages are immutable (no deletes)

---

## Data Migration Examples

### Add New Cleaner
```sql
INSERT INTO users (email, password, name, phone, role, created_at, updated_at)
VALUES ('cleaner@example.com', '$2y$12$hash...', 'John Cleaner', '+1-555-0200', 'cleaner', NOW(), NOW());

INSERT INTO cleaner_profiles (user_id, created_at, updated_at)
VALUES (LAST_INSERT_ID(), NOW(), NOW());
```

### Create Cleaning Request
```sql
INSERT INTO cleaning_requests 
(unit_id, owner_id, requested_start, requested_end, offered_amount, currency, status, created_at, updated_at)
VALUES (1, 1, '2024-11-20 10:00:00', '2024-11-20 13:00:00', 100.00, 'USD', 'open', NOW(), NOW());
```

### Accept Request (Atomic)
```sql
START TRANSACTION;
  SELECT * FROM cleaning_requests WHERE id = 5 FOR UPDATE;
  UPDATE cleaning_requests SET status = 'assigned', assigned_cleaner_id = 3, updated_at = NOW() WHERE id = 5;
  INSERT INTO message_threads (cleaning_request_id, owner_id, cleaner_id, created_at, updated_at)
  VALUES (5, 1, 3, NOW(), NOW());
  INSERT INTO audit_logs (actor_user_id, action_type, payload, auditable_type, auditable_id, created_at)
  VALUES (3, 'cleaning_request_accepted', '{"previous_status":"open"}', 'App\\Models\\CleaningRequest', 5, NOW());
COMMIT;
```

---

## Backup & Recovery

### Regular Backups
```bash
# Full backup
mysqldump -h db -u root -p cleansync > backup.sql

# With gzip compression
mysqldump -h db -u root -p cleansync | gzip > backup.sql.gz
```

### Point-in-Time Recovery
- Binary logs must be enabled
- Retain backups and binary logs for recovery window
- Document backup schedule and retention policy

---

## Monitoring Queries

### Database Size
```sql
SELECT table_name, ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb
FROM information_schema.tables
WHERE table_schema = 'cleansync'
ORDER BY size_mb DESC;
```

### Slow Queries
```sql
-- Enable slow query log
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 2;
```

### Index Usage
```sql
SELECT object_schema, object_name, count_read, count_write, count_delete, count_update
FROM performance_schema.table_io_waits_summary_by_index_usage
WHERE object_schema = 'cleansync'
ORDER BY count_read DESC;
```
