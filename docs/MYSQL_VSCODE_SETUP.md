# MySQL Extension Setup for VS Code

## Prerequisites
- MySQL extension installed in VS Code
- Docker containers running (`docker-compose up -d`)

## Connection Setup

### Method 1: Using the MySQL Extension UI

1. Open the MySQL extension in VS Code (click the MySQL icon in the Activity Bar)
2. Click the "+" button to add a new connection
3. Fill in the connection details:

```
Connection Name: CleanSync Database
Hostname: localhost
Port: 3306
Username: cleansync
Password: password
Database: cleansync
```

4. Click "Connect"

### Method 2: Using Command Palette

1. Press `Ctrl+Shift+P` (or `Cmd+Shift+P` on Mac)
2. Type "MySQL: New Connection"
3. Fill in the same connection details as above

## Connection Details Summary

```
Host: localhost
Port: 3306
Database: cleansync
Username: cleansync
Password: password
```

## Verification

To verify your database is running and accessible:

1. Make sure your Docker containers are running:
   ```bash
   docker-compose ps
   ```

2. You should see `clean-sync-db` container with status "Up"

3. Test the connection in VS Code MySQL extension:
   - Expand the connection in the MySQL Explorer
   - You should see your database tables listed

## Troubleshooting

### Connection Refused
- Ensure Docker containers are running: `docker-compose up -d`
- Check if port 3306 is available: `netstat -tulpn | grep 3306`

### Authentication Failed
- Verify the credentials match your `.env` file
- Try using root user with password "root" if needed

### Database Not Found
- Check if the database was created: The container should create it automatically on first run
- You can also manually create it if needed

## Useful MySQL Extension Features

- **Query Execution**: Write and run SQL queries directly
- **Schema Explorer**: Browse tables, views, and stored procedures
- **Data Viewer**: View and edit table data
- **Query History**: Track your executed queries
