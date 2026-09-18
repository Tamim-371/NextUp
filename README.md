# NextUp

Barber booking API (SRS V1). Laravel 12 + Sanctum. JSON under `/api`.

## Auth

- `POST /api/auth/register` — `role` must be `customer` or `barber`
- `POST /api/auth/login`
- `POST /api/auth/logout` — Bearer token
- `GET /api/users/me` — Bearer token
