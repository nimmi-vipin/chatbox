# Insurance Claims Chatbot

A simple chatbot built with Vue.js (frontend) and PHP (backend).

## Project Structure

```
chatbot/
├── frontend/
│   └── index.html       # Vue.js 3 SPA - chat UI
└── backend/
    └── chat.php         # PHP REST endpoint - intent routing & responses
```

## How It Works

1. User types a message in the Vue.js frontend
2. Vue sends a POST request to `backend/chat.php` with `{ message: "..." }`
3. PHP parses the message using regex intent matching
4. PHP returns a JSON response: `{ text, tag, quick, timestamp }`
5. Vue renders the response with quick reply buttons

## Running Locally

### Backend (PHP)

```bash
cd backend
php -S localhost:8000
```

### Frontend

Open `frontend/index.html` in a browser.

Update the fetch URL in `index.html` from the simulated response to:

```js
const res = await fetch("http://localhost:8000/chat.php", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ message: text }),
});
const response = await res.json();
```

## API

**POST** `/backend/chat.php`

Request:

```json
{ "message": "I want to lodge a vehicle claim" }
```

Response:

```json
{
  "text": "Got it — a vehicle claim. Our team will review and contact you within 2 business days.\n\nClaim reference: CLM-2026-AB1234 has been created.",
  "tag": "Claim lodged",
  "claim_ref": "CLM-2026-AB1234",
  "quick": ["Lodge another claim", "Check claim status", "Back to menu"],
  "timestamp": "10:30"
}
```

## Intent Mapping (PHP)

| User says               | Intent        | Response                 |
| ----------------------- | ------------- | ------------------------ |
| hi / hello / menu       | greet         | Welcome message          |
| lodge / new claim       | lodge         | Ask claim type           |
| vehicle / motor / car   | vehicle_claim | Create vehicle claim ref |
| home / contents / house | home_claim    | Create home claim ref    |
| health / medical        | health_claim  | Create health claim ref  |
| travel / trip           | travel_claim  | Create travel claim ref  |
| status / check          | check_status  | Show claim status        |
| policy / coverage       | policy_info   | Policy help              |
| agent / human / speak   | connect_agent | Agent contact details    |

## Key Talking Points (Interview)

- Vue 3 Composition API (`ref`, `nextTick`) for reactive state management
- PHP regex-based intent routing — lightweight NLP without a library
- REST API contract between frontend and backend (JSON in/out)
- Dynamic claim reference generation on the backend
- CORS headers on PHP for cross-origin requests
- Could extend with: MySQL to persist claims, JWT auth, PHPUnit tests for intent matching
