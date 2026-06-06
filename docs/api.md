# Inventory API Documentation

**Base URL:** `http://127.0.0.1:8000/api/v1`
**Auth:** Bearer Token (Laravel Sanctum)

---

## Authentication

### POST /api/v1/register
**Headers:**
| Key | Value |
|-----|-------|
| Content-Type | application/json |
| Accept | application/json |

**Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```
**Response 201:**
```json
{
    "success": true,
    "message": "User registered successfully.",
    "data": {
        "user": { "id": 1, "name": "John Doe", "email": "john@example.com" },
        "token": "1|abc123..."
    }
}
```

---

### POST /api/v1/login
**Headers:**
| Key | Value |
|-----|-------|
| Content-Type | application/json |
| Accept | application/json |

**Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```
**Response 200:**
```json
{
    "success": true,
    "message": "Login successful.",
    "data": {
        "user": { "id": 1, "name": "John Doe", "email": "john@example.com" },
        "token": "1|abc123..."
    }
}
```

---

### POST /api/v1/logout
**Headers:**
| Key | Value |
|-----|-------|
| Authorization | Bearer {token} |
| Accept | application/json |

**Response 200:**
```json
{
    "success": true,
    "message": "Logged out successfully.",
    "data": []
}
```

---

## Items

### GET /api/v1/items
**Headers:**
| Key | Value |
|-----|-------|
| Authorization | Bearer {token} |
| Accept | application/json |

**Response 200:**
```json
{
    "success": true,
    "message": "Items retrieved successfully.",
    "data": [...]
}
```

---

### POST /api/v1/items
**Headers:**
| Key | Value |
|-----|-------|
| Authorization | Bearer {token} |
| Content-Type | application/json |

**Body:**
```json
{
    "name": "Laptop",
    "description": "High performance laptop",
    "price": 15000000,
    "stock": 10,
    "sku": "LPT-001",
    "category_id": null
}
```
**Response 201:**
```json
{
    "success": true,
    "message": "Item created successfully.",
    "data": { ... }
}
```

---

### GET /api/v1/items/{id}
**Response 200:**
```json
{
    "success": true,
    "message": "Item retrieved successfully.",
    "data": { ... }
}
```
**Response 404:**
```json
{
    "success": false,
    "message": "Item not found.",
    "errors": []
}
```

---

### PUT /api/v1/items/{id}
**Body:** (semua field opsional)
```json
{
    "name": "Laptop Pro",
    "price": 18000000
}
```

---

### DELETE /api/v1/items/{id}
**Response 200:**
```json
{
    "success": true,
    "message": "Item deleted successfully.",
    "data": []
}
```

---

## Categories

### GET /api/v1/categories
### POST /api/v1/categories
**Body:**
```json
{
    "name": "Electronics",
    "description": "Electronic products"
}
```
### GET /api/v1/categories/{id}
### PUT /api/v1/categories/{id}
### DELETE /api/v1/categories/{id}

---

## Error Response Structure
```json
{
    "success": false,
    "message": "Pesan error.",
    "errors": {}
}
```

| Status | Keterangan |
|--------|------------|
| 200 | OK |
| 201 | Created |
| 401 | Unauthenticated |
| 404 | Not Found |
| 422 | Validation Error |