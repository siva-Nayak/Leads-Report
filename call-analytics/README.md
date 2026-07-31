# Kinetiq Call Analytics

An original, enterprise call-intelligence dashboard and REST API foundation. It is intentionally separated from the existing Laravel CRM in this repository so neither application is disrupted.

## Run locally

Backend (Python 3.11+):

```powershell
cd call-analytics/backend
python -m venv .venv
.\.venv\Scripts\Activate.ps1
pip install -r requirements.txt
uvicorn app.main:app --reload --port 8000
```

Frontend (Node 20+):

```powershell
cd call-analytics/frontend
npm install
npm run dev
```

Open `http://localhost:5173`. The dashboard is populated with purposeful demo data. API documentation is available at `http://localhost:8000/docs`.

For protected API testing, call `POST /api/v1/auth/login` with `admin@kinetiq.local` and `password123`, then use the returned bearer token. Change this demo account before deployment.

## Architecture and next production steps

- `frontend/`: React + Bootstrap + Chart.js dashboard with responsive navigation and dark mode.
- `backend/app/main.py`: versioned REST endpoints, request validation, pagination, filtering, CORS, and JWT bearer protection.
- `backend/app/models.py`: initial SQLAlchemy MySQL-ready entity schema.
- `docs/`: API and database design references.

Before production, replace the in-memory repository in `main.py` with SQLAlchemy sessions and Alembic migrations; add Argon2/bcrypt password hashes, refresh-token rotation, rate limiting, audit events, exports, object storage for recordings, and a background-job queue. Configuration belongs in environment variables (see `.env.example`).
