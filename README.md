# NivaPress REST API Documentation & Code Examples (`/api/v1`)

[![Sign Up Free](https://img.shields.io/badge/Get_API_Key-chat.nivapress.com-075E54?style=for-the-badge)](https://chat.nivapress.com/register)
[![Pricing](https://img.shields.io/badge/Free_Starter-1,000_Msgs_%2F_Mo-25D366?style=for-the-badge)](https://chat.nivapress.com/pricing)

Official developer reference and code examples for the **[NivaPress](https://chat.nivapress.com)** WhatsApp Business API & Omnichannel CRM (`https://chat.nivapress.com/api/v1`).

Works with **both** **WhatsApp QR (Linked Device)** and **Official Meta Cloud API (0% Markup)**.

---

## Authentication

All `/api/v1/*` requests require a Bearer API key (`wsk_...`) generated from **Dashboard → REST API** at [chat.nivapress.com](https://chat.nivapress.com):

```http
Authorization: Bearer wsk_your_api_key_here
Accept: application/json
Content-Type: application/json
```

---

## 1. Account & Usage

### `GET /api/v1/me` — Workspace, Plan & Limits
**Response (`200 OK`):**
```json
{
  "data": {
    "account": { "name": "Dipak Das", "email": "owner@example.com" },
    "workspace": { "id": 1, "name": "My Store", "slug": "my-store", "timezone": "Asia/Kolkata", "currency": "INR" },
    "plan": { "id": 1, "name": "Starter", "is_free": true },
    "limits": { "monthly_messages_limit": 1000, "contacts_limit": 500, "device_limit": 1, "user_seat_limit": 1 },
    "features": { "broadcast": true, "autoreply": true, "template": true }
  }
}
```

### `GET /api/v1/usage` — Monthly Quota & Wallet Credits
**Response (`200 OK`):**
```json
{
  "data": {
    "period": { "label": "December 2026", "resets_on": "Jan 1", "days_left": 20 },
    "plan": { "name": "Starter", "valid_until": null, "valid_until_days": null },
    "messages": { "used": 42, "limit": 1000, "unlimited": false, "remaining": 958, "percent": 4 },
    "credits": 500
  }
}
```

---

## 2. Send & Read WhatsApp Messages

### `POST /api/v1/messages` — Send Text or Media Message
Send a single WhatsApp message (text, image, video, document, or audio) via your active WhatsApp QR or Meta Cloud API device.

**Request Body:**
```json
{
  "to": "919876543210",
  "text": "Hello! Your order #1042 has been confirmed.",
  "type": "text"
}
```
*(To send media, include `"type": "image"` and `"media_url": "https://example.com/banner.jpg"` — or send `multipart/form-data` with a `media` file.)*

**Response (`201 Created` / `200 OK`):**
```json
{
  "data": {
    "id": 1842,
    "direction": "out",
    "to_number": "919876543210",
    "body": "Hello! Your order #1042 has been confirmed.",
    "status": "sent",
    "created_at": "2026-12-12T18:30:00Z"
  }
}
```

### `GET /api/v1/messages` & `GET /api/v1/messages/{id}`
Read message history and delivery status (`sent`, `delivered`, `read`, `failed`).

### `GET /api/v1/conversations` & `GET /api/v1/conversations/{id}/messages`
Fetch Unified Team Inbox threads and messages.

### `POST /api/v1/media`
Upload a media file once (`multipart/form-data` field `file`) and reuse its hosted URL across sends.

---

## 3. Meta Cloud API Templates

- `GET /api/v1/templates` — List approved/pending/rejected templates.
- `GET /api/v1/templates/categories` — List supported categories (`MARKETING`, `UTILITY`, `AUTHENTICATION`).
- `POST /api/v1/templates` — Create/submit a template to Meta.
- `POST /api/v1/templates/{id}/send` — Send an approved template with variables:

```json
{
  "to": "919876543210",
  "variables": ["Rahul", "#1042", "₹1,499"]
}
```

---

## 4. Broadcasts, Campaigns & Scheduled Sends

- `POST /api/v1/broadcasts` — Launch a broadcast to a contact list or group.
- `GET /api/v1/broadcasts` / `GET /api/v1/broadcasts/{id}` / `GET /api/v1/broadcasts/{id}/recipients` / `POST /api/v1/broadcasts/{id}/stop`
- `GET /api/v1/campaigns/statistics` / `GET /api/v1/campaigns` / `POST /api/v1/campaigns` / `POST /api/v1/campaigns/{id}/stop`
- `POST /api/v1/scheduled` / `GET /api/v1/scheduled` / `DELETE /api/v1/scheduled/{id}`

---

## 5. Contacts, Groups, Pipelines & Leads

- `GET /api/v1/contacts` / `POST /api/v1/contacts` / `GET /api/v1/contacts/{id}` / `PUT /api/v1/contacts/{id}` / `DELETE /api/v1/contacts/{id}`
- `GET /api/v1/contact-groups` / `POST /api/v1/contact-groups` / `DELETE /api/v1/contact-groups/{id}`
- `GET /api/v1/pipelines` — List sales pipelines & Kanban stages.
- `GET /api/v1/leads` — Fetch Meta Lead Ads submissions with ad attribution.

---

## 6. Devices, Channels, Flows, Auto-Replies & Webhooks

- `GET /api/v1/devices` / `GET /api/v1/devices/{id}` — List connected WhatsApp QR & Meta Cloud API numbers.
- `GET /api/v1/channels` / `POST /api/v1/channels/broadcast` — Omnichannel listing & broadcast (WhatsApp, Facebook, Instagram, Telegram).
- `GET /api/v1/flows` / `POST /api/v1/flows/{id}/enroll` / `GET /api/v1/flows/{id}/subscribers` — Enroll contacts into chatbot flows.
- `GET /api/v1/auto-replies` / `POST /api/v1/auto-replies` / `PUT /api/v1/auto-replies/{id}` / `DELETE /api/v1/auto-replies/{id}`
- `GET /api/v1/webhooks` / `POST /api/v1/webhooks` / `DELETE /api/v1/webhooks/{id}` — Register outbound webhook URLs for real-time inbound & status events.

---

## Code Examples
- **PHP:** [`/php/send_message.php`](php/send_message.php)
- **Node.js:** [`/node/send_message.js`](node/send_message.js)
- **cURL:** [`/curl/examples.sh`](curl/examples.sh)

## Get Started Free
- **Sign Up Free (1,000 msgs/mo):** https://chat.nivapress.com/register
- **Connect WhatsApp QR or Meta Cloud API:** https://chat.nivapress.com/devices
- **WooCommerce Plugin:** https://github.com/nivapress/nivapress-woocommerce