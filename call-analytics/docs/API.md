# API guide

All business endpoints are under `/api/v1` and require `Authorization: Bearer <token>`.

| Resource | Implemented endpoints | Query controls |
| --- | --- | --- |
| Authentication | `POST /auth/login` | — |
| Dashboard | `GET /dashboard` | — |
| Employees | `GET /employees`, `POST /employees` | `q`, `offset`, `limit` |
| Customers | `GET /customers` | `q`, `offset`, `limit` |
| Calls | `GET /calls`, `POST /calls` | `call_type`, `offset`, `limit` |
| Leads | `GET /leads` | `status_filter` |

The interactive OpenAPI contract at `/docs` is the source of truth for request and response schemas. List responses return `{ data, meta }`, where `meta` includes `total`, `offset`, and `limit`.

## Error contract

Validation errors use FastAPI’s standard `422` response. Invalid credentials/tokens return `401`; duplicate resources return `409`. Do not expose internal exception details in production; configure structured error logging and a global exception handler when replacing the demo repository.
