#!/usr/bin/env bash
curl -X POST https://chat.nivapress.com/api/v1/messages \
  -H "Authorization: Bearer YOUR_WSK_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"to":"919876543210","message":"Hello from NivaPress API!"}'
