# Lead API Documentation

## Overview
This API provides endpoints for managing leads in the system. All endpoints require authentication via Bearer token.

## Authentication
- **Endpoint**: `POST /api/login`
- **Description**: Login to get authentication token
- **Request Body**:
  ```json
  {
    "email": "user@example.com",
    "password": "password"
  }
  ```
- **Response**:
  ```json
  {
    "user": {...},
    "token": "your_token_here",
    "expires_at": "2024-01-01T12:00:00.000000Z"
  }
  ```

## Lead Endpoints

### 1. Get Leads List
- **Endpoint**: `GET /api/leads`
- **Description**: Retrieve list of leads with basic information
- **Query Parameters**:
  - `status_id` (optional): Filter by status ID
  - `user_id` (optional): Filter by user ID
- **Response**:
  ```json
  {
    "success": true,
    "data": [
      {
        "id": "uuid",
        "code": "LD-XXXXXXXX",
        "name": "Lead Name",
        "customer_name": "Customer Name",
        "phone_numbers": ["081234567890", "081234567891"],
        "status": {
          "id": "uuid",
          "code": "NEW",
          "name": "New"
        },
        "created_at": "2024-01-01T12:00:00.000000Z",
        "updated_at": "2024-01-01T12:00:00.000000Z"
      }
    ]
  }
  ```

### 2. Create Lead
- **Endpoint**: `POST /api/leads`
- **Description**: Create a new lead
- **Request Body**:
  ```json
  {
    "name": "Lead Name",
    "description": "Lead description (optional)",
    "customer_id": "customer_uuid",
    "product_ids": ["product_uuid1", "product_uuid2"],
    "status_id": "status_uuid"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Lead created successfully",
    "data": {
      // Detailed lead information (see Get Lead Detail response)
    }
  }
  ```

### 3. Get Lead Detail
- **Endpoint**: `GET /api/leads/{id}`
- **Description**: Get detailed information of a specific lead
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "id": "uuid",
      "code": "LD-XXXXXXXX",
      "name": "Lead Name",
      "description": "Lead description",
      "created_at": "2024-01-01T12:00:00.000000Z",
      "updated_at": "2024-01-01T12:00:00.000000Z",
      "customer": {
        "id": "uuid",
        "name": "Customer Name",
        "address": "Customer Address",
        "postal_code": "12345",
        "province": {
          "id": "uuid",
          "code": "32",
          "name": "Jawa Barat"
        },
        "city": {
          "id": "uuid",
          "code": "3201",
          "name": "Bogor"
        },
        "district": {
          "id": "uuid",
          "code": "320101",
          "name": "Bogor Selatan"
        },
        "sub_district": {
          "id": "uuid",
          "code": "3201011001",
          "name": "Paledang",
          "postal_code": "16121"
        },
        "phone_numbers": [
          {
            "id": "uuid",
            "phone_number": "081234567890"
          },
          {
            "id": "uuid",
            "phone_number": "081234567891"
          }
        ]
      },
      "products": [
        {
          "id": "uuid",
          "code": "PRD001",
          "name": "Product Name",
          "price": 1000000.00
        }
      ],
      "status": {
        "id": "uuid",
        "code": "NEW",
        "name": "New"
      },
      "user": {
        "id": "uuid",
        "name": "User Name",
        "email": "user@example.com"
      }
    }
  }
  ```

### 4. Update Lead Information
- **Endpoint**: `PUT /api/leads/{id}` or `PATCH /api/leads/{id}`
- **Description**: Update lead information (cannot update if status is Converted)
- **Request Body** (all fields optional):
  ```json
  {
    "name": "Updated Lead Name",
    "description": "Updated description",
    "customer_id": "new_customer_uuid",
    "product_ids": ["product_uuid1", "product_uuid2"]
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Lead updated successfully",
    "data": {
      // Detailed lead information (see Get Lead Detail response)
    }
  }
  ```

### 5. Update Lead Status
- **Endpoint**: `PATCH /api/leads/{id}/status`
- **Description**: Update lead status (cannot update if current status is Converted)
- **Request Body**:
  ```json
  {
    "status_id": "status_uuid"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Lead status updated successfully",
    "data": {
      // Detailed lead information (see Get Lead Detail response)
    }
  }
  ```

### 6. Delete Lead
- **Endpoint**: `DELETE /api/leads/{id}`
- **Description**: Delete a lead (cannot delete if status is Converted)
- **Response**:
  ```json
  {
    "success": true,
    "message": "Lead deleted successfully"
  }
  ```

### 7. Get Available Statuses
- **Endpoint**: `GET /api/leads/statuses/available`
- **Description**: Get list of available lead statuses
- **Response**:
  ```json
  {
    "success": true,
    "data": [
      {
        "id": "uuid",
        "code": "NEW",
        "name": "New"
      },
      {
        "id": "uuid",
        "code": "CONTACTED",
        "name": "Contacted"
      },
      {
        "id": "uuid",
        "code": "UNQUALIFIED",
        "name": "Unqualified"
      },
      {
        "id": "uuid",
        "code": "IN_PROGRESS",
        "name": "In Progress"
      },
      {
        "id": "uuid",
        "code": "CONVERTED",
        "name": "Converted"
      },
      {
        "id": "uuid",
        "code": "CLOSED",
        "name": "Closed"
      }
    ]
  }
  ```

## Lead Statuses
The system supports the following lead statuses:
- **NEW**: Initial status for new leads
- **CONTACTED**: Lead has been contacted
- **UNQUALIFIED**: Lead is not qualified
- **IN_PROGRESS**: Lead is being processed
- **CONVERTED**: Lead has been successfully converted (cannot be modified)
- **CLOSED**: Lead has been closed

## Business Rules
1. **Converted Status Restriction**: Leads with "CONVERTED" status cannot be:
   - Updated (information or status)
   - Deleted
2. **Authentication**: All endpoints require valid Bearer token
3. **Lead Code**: Automatically generated in format "LD-XXXXXXXX" (8 random characters)
4. **Customer-Product Relationship**: A lead can have multiple customers and products

## Error Responses
All endpoints return consistent error responses:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    // Validation errors (if applicable)
  }
}
```

Common HTTP status codes:
- `200`: Success
- `201`: Created successfully
- `400`: Bad request (business rule violation)
- `401`: Unauthorized
- `404`: Resource not found
- `422`: Validation error
- `500`: Internal server error
