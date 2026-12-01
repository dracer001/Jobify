# Jobify API

Base URL (local): `http://127.0.0.1:8000/api`

## Conventions

- Send `Accept: application/json` and `Content-Type: application/json` on every request.
- Authenticated endpoints need `Authorization: Bearer <token>`.
- Errors are always JSON. Validation failures return `422` with this shape:

```json
{ "message": "The email field is required.", "errors": { "email": ["The email field is required."] } }
```

- Money is always an integer in kobo (₦1,000 = `100000`).

## Auth

| Method | Path | Auth | Success | Failures |
| --- | --- | --- | --- | --- |
| POST | `/register` | no | `201` `{ user, token }` | `422` validation |
| POST | `/login` | no | `200` `{ user, token }` | `422` wrong credentials, `403` suspended, `429` more than 5 attempts a minute |
| POST | `/logout` | yes | `204` no body | `401` |
| GET | `/me` | yes | `200` `{ user }` | `401` |

### Register body

| Field | Rules |
| --- | --- |
| `name` | required, max 255 |
| `email` | required, valid email, unique |
| `password` | required, at least 8 characters |
| `account_type` | required, `individual` or `organization` |

### Login body

`email` and `password`, both required. A wrong email and a wrong password return the same message on purpose.

### User object

`id`, `name`, `email`, `account_type`, `bio`, `country`, `city`, `created_at`. Nothing else is ever returned.

## Health

`GET /health` returns `{ status, app, database, time }`. `database` is `up` or `down`.