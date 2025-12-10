# TindApp API Testing Guide

## Base URL
- Local: `http://localhost:8000/api`
- Production: `http://your-domain.com/api`

## Endpoints Overview

### 1. Get People (Recommended List)

**Endpoint:** `GET /v1/people`

**Description:** Get paginated list of all recommended people with their pictures

**Query Parameters:**
- `page` (integer, optional, default: 1) - Page number
- `per_page` (integer, optional, default: 10) - Items per page

**cURL Example:**
```bash
curl -X GET "http://localhost:8000/api/v1/people?page=1&per_page=10"
```

**Success Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Alice Johnson",
      "age": 25,
      "location": "New York",
      "like_count": 0,
      "created_at": "2025-12-10T00:00:00.000000Z",
      "updated_at": "2025-12-10T00:00:00.000000Z",
      "pictures": [
        {
          "id": 1,
          "person_id": 1,
          "image_url": "https://example.com/image.jpg",
          "image_path": "pictures/1/1.jpg",
          "order": 0,
          "created_at": "2025-12-10T00:00:00.000000Z",
          "updated_at": "2025-12-10T00:00:00.000000Z"
        }
      ]
    }
  ],
  "pagination": {
    "total": 8,
    "per_page": 10,
    "current_page": 1,
    "last_page": 1,
    "from": 1,
    "to": 8
  }
}
```

---

### 2. Get Single Person

**Endpoint:** `GET /v1/people/{id}`

**Description:** Get details of a specific person by ID

**Path Parameters:**
- `id` (integer, required) - Person ID

**cURL Example:**
```bash
curl -X GET "http://localhost:8000/api/v1/people/1"
```

**Success Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Alice Johnson",
    "age": 25,
    "location": "New York",
    "like_count": 5,
    "pictures": [...]
  }
}
```

**Error Response (404):**
```json
{
  "success": false,
  "message": "Person not found"
}
```

---

### 3. Like a Person

**Endpoint:** `POST /v1/like`

**Description:** Mark a person as liked by the user

**Request Body:**
```json
{
  "person_id": 1,
  "session_id": "abc123def456"
}
```

**Request Parameters:**
- `person_id` (integer, required) - ID of the person to like
- `session_id` (string, optional) - Session ID for tracking anonymous users

**cURL Example:**
```bash
curl -X POST "http://localhost:8000/api/v1/like" \
  -H "Content-Type: application/json" \
  -d '{
    "person_id": 1,
    "session_id": "abc123def456"
  }'
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Person liked successfully",
  "data": {
    "person_id": 1,
    "like_count": 1
  }
}
```

**Error Response (400):**
```json
{
  "success": false,
  "message": "Already liked this person"
}
```

---

### 4. Dislike a Person

**Endpoint:** `POST /v1/dislike`

**Description:** Remove a person from the liked list

**Request Body:**
```json
{
  "person_id": 1,
  "session_id": "abc123def456"
}
```

**Request Parameters:**
- `person_id` (integer, required) - ID of the person to dislike
- `session_id` (string, optional) - Session ID

**cURL Example:**
```bash
curl -X POST "http://localhost:8000/api/v1/dislike" \
  -H "Content-Type: application/json" \
  -d '{
    "person_id": 1,
    "session_id": "abc123def456"
  }'
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Person disliked successfully"
}
```

---

### 5. Get Liked People List

**Endpoint:** `GET /v1/liked`

**Description:** Get paginated list of people liked by the user

**Query Parameters:**
- `page` (integer, optional, default: 1) - Page number
- `per_page` (integer, optional, default: 10) - Items per page
- `session_id` (string, optional) - Session ID for anonymous users

**cURL Example:**
```bash
curl -X GET "http://localhost:8000/api/v1/liked?page=1&per_page=10&session_id=abc123def456"
```

**Success Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Alice Johnson",
      "age": 25,
      "location": "New York",
      "like_count": 5,
      "pictures": [...]
    }
  ],
  "pagination": {
    "total": 3,
    "per_page": 10,
    "current_page": 1,
    "last_page": 1,
    "from": 1,
    "to": 3
  }
}
```

---

## Testing Steps

### 1. Generate Session ID

```bash
SESSION_ID="session_$(date +%s)_$(shuf -i 100000-999999 -n 1)"
echo $SESSION_ID
```

### 2. Test Get People Endpoint

```bash
curl -X GET "http://localhost:8000/api/v1/people?page=1&per_page=5" \
  -H "Accept: application/json"
```

### 3. Test Like Endpoint

```bash
curl -X POST "http://localhost:8000/api/v1/like" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "person_id": 1,
    "session_id": "'$SESSION_ID'"
  }'
```

### 4. Verify Like Was Recorded

```bash
curl -X GET "http://localhost:8000/api/v1/liked?page=1&per_page=10&session_id='$SESSION_ID'" \
  -H "Accept: application/json"
```

### 5. Test Dislike

```bash
curl -X POST "http://localhost:8000/api/v1/dislike" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "person_id": 1,
    "session_id": "'$SESSION_ID'"
  }'
```

---

## Postman Collection

Import this into Postman for easier testing:

```json
{
  "info": {
    "name": "TindApp API",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Get People",
      "request": {
        "method": "GET",
        "url": "{{baseUrl}}/v1/people?page=1&per_page=10"
      }
    },
    {
      "name": "Get Single Person",
      "request": {
        "method": "GET",
        "url": "{{baseUrl}}/v1/people/1"
      }
    },
    {
      "name": "Like Person",
      "request": {
        "method": "POST",
        "url": "{{baseUrl}}/v1/like",
        "body": {
          "mode": "raw",
          "raw": "{\"person_id\": 1, \"session_id\": \"test_session\"}"
        }
      }
    },
    {
      "name": "Dislike Person",
      "request": {
        "method": "POST",
        "url": "{{baseUrl}}/v1/dislike",
        "body": {
          "mode": "raw",
          "raw": "{\"person_id\": 1, \"session_id\": \"test_session\"}"
        }
      }
    },
    {
      "name": "Get Liked People",
      "request": {
        "method": "GET",
        "url": "{{baseUrl}}/v1/liked?page=1&per_page=10&session_id=test_session"
      }
    }
  ],
  "variable": [
    {
      "key": "baseUrl",
      "value": "http://localhost:8000/api"
    }
  ]
}
```

---

## Expected Error Responses

### 400 Bad Request
```json
{
  "success": false,
  "message": "Validation errors",
  "errors": {
    "person_id": ["The person_id field is required."]
  }
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Person not found"
}
```

### 422 Unprocessable Entity
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "person_id": ["The selected person_id is invalid."]
  }
}
```

---

## Performance Tips

1. **Pagination**: Always use pagination to limit data
2. **Session Management**: Generate unique session IDs for anonymous users
3. **Caching**: API responses can be cached on client side
4. **Batch Operations**: Combine requests where possible

---

## API Documentation

Full Swagger documentation available at:
- Local: `http://localhost:8000/api/documentation`
- Production: `http://your-domain.com/api/documentation`
