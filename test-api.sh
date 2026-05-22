#!/bin/bash

# Online Store API - Curl Testing Commands
# Test all endpoints of the API

BASE_URL="http://localhost:8000"

echo "=== Online Store API - Testing Guide ==="
echo "Base URL: $BASE_URL"
echo ""

# 1. Get all products
echo "1. Get all products:"
curl -X GET "$BASE_URL/api/products" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json"
echo -e "\n\n"

# 2. Get specific product
echo "2. Get specific product (ID 1):"
curl -X GET "$BASE_URL/api/products/1" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json"
echo -e "\n\n"

# 3. Get current flash sales
echo "3. Get current flash sales:"
curl -X GET "$BASE_URL/api/flash-sales" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json"
echo -e "\n\n"

# 4. Get inventory for a product
echo "4. Get inventory for product (ID 1):"
curl -X GET "$BASE_URL/api/inventory/1" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json"
echo -e "\n\n"

# 5. Create a single item order
echo "5. Create order with single item:"
curl -X POST "$BASE_URL/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "customer_email": "customer1@example.com",
    "items": [
      {
        "product_id": 1,
        "quantity": 2
      }
    ]
  }'
echo -e "\n\n"

# 6. Create multi-item order
echo "6. Create order with multiple items:"
curl -X POST "$BASE_URL/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "customer_email": "customer2@example.com",
    "items": [
      {
        "product_id": 1,
        "quantity": 1
      },
      {
        "product_id": 2,
        "quantity": 3
      }
    ]
  }'
echo -e "\n\n"

# 7. Get order details
echo "7. Get order details (ID 1):"
curl -X GET "$BASE_URL/api/orders/1" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json"
echo -e "\n\n"

# 8. Test validation - missing email
echo "8. Test validation - missing customer_email:"
curl -X POST "$BASE_URL/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "items": [
      {
        "product_id": 1,
        "quantity": 1
      }
    ]
  }'
echo -e "\n\n"

# 9. Test validation - invalid email
echo "9. Test validation - invalid email:"
curl -X POST "$BASE_URL/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "customer_email": "not-an-email",
    "items": [
      {
        "product_id": 1,
        "quantity": 1
      }
    ]
  }'
echo -e "\n\n"

# 10. Test validation - empty items
echo "10. Test validation - empty items array:"
curl -X POST "$BASE_URL/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "customer_email": "customer@example.com",
    "items": []
  }'
echo -e "\n\n"

# 11. Test validation - invalid product ID
echo "11. Test validation - invalid product ID:"
curl -X POST "$BASE_URL/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "customer_email": "customer@example.com",
    "items": [
      {
        "product_id": 99999,
        "quantity": 1
      }
    ]
  }'
echo -e "\n\n"

# 12. Test 404 - non-existent product
echo "12. Test 404 - get non-existent product:"
curl -X GET "$BASE_URL/api/products/99999" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json"
echo -e "\n\n"

# 13. Test 404 - non-existent order
echo "13. Test 404 - get non-existent order:"
curl -X GET "$BASE_URL/api/orders/99999" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json"
echo -e "\n\n"

echo "=== End of Tests ==="
