# Database schema plan

The SQLAlchemy starter schema defines the core `employees`, `customers`, and `calls` tables. Complete the normalized MySQL schema with migrations before production:

| Table | Purpose | Important indexes |
| --- | --- | --- |
| users, roles, permissions | authentication and RBAC | users.email, role mappings |
| employees, departments | staff directory and reporting hierarchy | employee_id, department_id |
| customers | contacts and assigned ownership | phone, assigned_employee_id |
| calls, call_notes | immutable call facts and notes | occurred_at, employee_id, customer_id, call_type |
| leads, lead_history, follow_ups | pipeline and reminder history | owner_id, status, follow_up_at |
| notifications | in-app delivery state | user_id, read_at |
| activity_logs, audit_logs | security and accountability | actor_id, created_at, entity/type |
| settings, reports | tenant configuration and generated exports | tenant_id, created_at |

Use UTC timestamps, integer/bigint primary keys, explicit foreign keys, and `deleted_at` soft-deletion columns for user-editable operational entities. Store call recordings in object storage and persist only a signed URL reference in `calls`.
