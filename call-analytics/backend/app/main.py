from __future__ import annotations

import os
from datetime import datetime, timedelta, timezone
from typing import Literal

import jwt
from fastapi import Depends, FastAPI, HTTPException, Query, status
from fastapi.middleware.cors import CORSMiddleware
from fastapi.security import HTTPAuthorizationCredentials, HTTPBearer
from pydantic import BaseModel, EmailStr, Field

app = FastAPI(title="Kinetiq Call Analytics API", version="1.0.0")
app.add_middleware(
    CORSMiddleware,
    allow_origins=os.getenv("CORS_ORIGINS", "http://localhost:5173").split(","),
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

SECRET = os.getenv("JWT_SECRET", "development-secret-change-me")
security = HTTPBearer()
Role = Literal["super_admin", "admin", "team_leader", "employee"]


class LoginRequest(BaseModel):
    email: EmailStr
    password: str = Field(min_length=8)


class Employee(BaseModel):
    id: int
    employee_id: str
    name: str
    email: EmailStr
    department: str
    designation: str
    phone: str
    status: Literal["active", "inactive"] = "active"


class Customer(BaseModel):
    id: int
    name: str
    phone: str
    email: EmailStr | None = None
    city: str | None = None
    state: str | None = None
    tags: list[str] = []
    lead_status: str = "new"
    assigned_employee_id: int | None = None


class CallLog(BaseModel):
    id: int
    employee_id: int
    customer_id: int
    type: Literal["incoming", "outgoing", "missed", "rejected"]
    duration_seconds: int = Field(ge=0)
    occurred_at: datetime
    disposition: str = "Connected"
    notes: str | None = None


class Lead(BaseModel):
    id: int
    customer_id: int
    owner_id: int
    status: Literal["new", "contacted", "qualified", "won", "lost"] = "new"
    priority: Literal["low", "medium", "high"] = "medium"
    follow_up_at: datetime | None = None
    source: str = "Manual"


EMPLOYEES = [
    Employee(id=1, employee_id="KIN-001", name="Aarav Mehta", email="aarav@kinetiq.local", department="Sales", designation="Team Lead", phone="+91 98765 10001"),
    Employee(id=2, employee_id="KIN-002", name="Diya Sharma", email="diya@kinetiq.local", department="Sales", designation="Account Executive", phone="+91 98765 10002"),
    Employee(id=3, employee_id="KIN-003", name="Kabir Singh", email="kabir@kinetiq.local", department="Support", designation="Support Specialist", phone="+91 98765 10003"),
]
CUSTOMERS = [
    Customer(id=1, name="Maya Rao", phone="+91 98111 20411", email="maya@example.com", city="Bengaluru", state="Karnataka", tags=["Enterprise", "Hot"], lead_status="qualified", assigned_employee_id=1),
    Customer(id=2, name="Rohan Gupta", phone="+91 98220 50331", email="rohan@example.com", city="Pune", state="Maharashtra", tags=["Renewal"], lead_status="contacted", assigned_employee_id=2),
    Customer(id=3, name="Ananya Iyer", phone="+91 98450 77321", city="Chennai", state="Tamil Nadu", tags=["Inbound"], lead_status="new", assigned_employee_id=3),
]
now = datetime.now(timezone.utc)
CALLS = [
    CallLog(id=1, employee_id=1, customer_id=1, type="outgoing", duration_seconds=742, occurred_at=now - timedelta(minutes=18), disposition="Demo booked", notes="Requested a proposal."),
    CallLog(id=2, employee_id=2, customer_id=2, type="incoming", duration_seconds=386, occurred_at=now - timedelta(hours=2), disposition="Connected"),
    CallLog(id=3, employee_id=3, customer_id=3, type="missed", duration_seconds=0, occurred_at=now - timedelta(hours=3), disposition="Call back"),
    CallLog(id=4, employee_id=1, customer_id=2, type="outgoing", duration_seconds=521, occurred_at=now - timedelta(days=1), disposition="Connected"),
]
LEADS = [Lead(id=1, customer_id=1, owner_id=1, status="qualified", priority="high", follow_up_at=now + timedelta(days=1), source="Website")]


def token_for(role: Role = "admin") -> str:
    return jwt.encode({"sub": "1", "role": role, "exp": datetime.now(timezone.utc) + timedelta(hours=8)}, SECRET, algorithm="HS256")


def current_user(credentials: HTTPAuthorizationCredentials = Depends(security)) -> dict:
    try:
        return jwt.decode(credentials.credentials, SECRET, algorithms=["HS256"])
    except jwt.PyJWTError as exc:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Invalid or expired token") from exc


def page(items: list, offset: int, limit: int):
    return {"data": items[offset:offset + limit], "meta": {"total": len(items), "offset": offset, "limit": limit}}


@app.get("/health")
def health():
    return {"status": "ok", "service": "kinetiq-call-analytics"}


@app.post("/api/v1/auth/login")
def login(payload: LoginRequest):
    # Replace this demo lookup with password-hash validation backed by the users table.
    if payload.email != "admin@kinetiq.local" or payload.password != "password123":
        raise HTTPException(status_code=401, detail="Invalid email or password")
    return {"access_token": token_for(), "token_type": "bearer", "user": {"name": "Kinetiq Admin", "role": "admin"}}


@app.get("/api/v1/dashboard", dependencies=[Depends(current_user)])
def dashboard():
    connected = [c for c in CALLS if c.type in ("incoming", "outgoing")]
    duration = sum(c.duration_seconds for c in connected)
    return {
        "kpis": {"employees": len(EMPLOYEES), "total_calls": len(CALLS), "incoming": 1, "outgoing": 2, "missed": 1, "rejected": 0, "avg_duration_seconds": round(duration / len(connected)), "success_rate": 75},
        "trend": [{"day": day, "calls": calls, "connected": connected_calls} for day, calls, connected_calls in [("Mon", 18, 14), ("Tue", 24, 18), ("Wed", 20, 15), ("Thu", 31, 25), ("Fri", 28, 22), ("Sat", 16, 12), ("Sun", 12, 9)]],
        "top_performers": [{"name": "Aarav Mehta", "calls": 44, "rate": 89}, {"name": "Diya Sharma", "calls": 38, "rate": 84}, {"name": "Kabir Singh", "calls": 31, "rate": 79}],
        "recent_calls": CALLS[:5],
    }


@app.get("/api/v1/employees", dependencies=[Depends(current_user)])
def employees(q: str = "", offset: int = 0, limit: int = Query(20, le=100)):
    items = [e for e in EMPLOYEES if q.lower() in f"{e.name} {e.department} {e.employee_id}".lower()]
    return page(items, offset, limit)


@app.post("/api/v1/employees", status_code=201, dependencies=[Depends(current_user)])
def create_employee(payload: Employee):
    if any(e.email == payload.email for e in EMPLOYEES):
        raise HTTPException(409, "Employee email already exists")
    EMPLOYEES.append(payload)
    return payload


@app.get("/api/v1/customers", dependencies=[Depends(current_user)])
def customers(q: str = "", offset: int = 0, limit: int = Query(20, le=100)):
    items = [c for c in CUSTOMERS if q.lower() in f"{c.name} {c.phone} {c.city}".lower()]
    return page(items, offset, limit)


@app.get("/api/v1/calls", dependencies=[Depends(current_user)])
def calls(call_type: str | None = None, offset: int = 0, limit: int = Query(20, le=100)):
    items = [c for c in CALLS if not call_type or c.type == call_type]
    return page(items, offset, limit)


@app.post("/api/v1/calls", status_code=201, dependencies=[Depends(current_user)])
def create_call(payload: CallLog):
    CALLS.append(payload)
    return payload


@app.get("/api/v1/leads", dependencies=[Depends(current_user)])
def leads(status_filter: str | None = None):
    return [lead for lead in LEADS if not status_filter or lead.status == status_filter]
