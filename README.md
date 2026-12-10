# 📦 TrackSys - Courier & Shipment Tracking System

A complete PHP + MySQL tracking system with an admin panel, customer portal,
public tracking page and a JSON REST API.

## ✨ Features
- **Public tracking** - no login needed, live timeline, progress bar, QR code, auto-refresh (60s)
- **Admin panel** - dashboard analytics, revenue, status breakdown, create/manage shipments,
  status updates with location + history, printable shipping labels, CSV export, search/filter/pagination
- **Customer portal** - register/login, book pickups online, live cost estimator, track own shipments
- **REST API** - `GET /api/track.php?tracking=NUMBER` returns JSON (CORS enabled)
- **Extras** - auto tracking numbers, auto cost & ETA calculation, delayed-shipment detection,
  copy tracking link, demo data

## 🔒 Security
- PDO prepared statements (SQL-injection safe)
- `password_hash()` / `password_verify()` (bcrypt)
- CSRF tokens on every POST form
- XSS-safe output via `htmlspecialchars()`

## 🚀 Setup (XAMPP / WAMP / LAMP)
1. Copy the `tracksys` folder into `htdocs` (or your web root).
2. Open phpMyAdmin → import **`database.sql`**, then **`admin_table.sql`**.
3. Edit DB credentials in **`config.php`** if needed (default: `root` / empty password).
4. Visit `http://localhost/tracksys/`.

## 🔑 Default Login
| Role | URL | Credentials |
|------|-----|-------------|
| Admin | `/admin/login.php` | `admin` / `admin123` (auto-created on first visit) |
| Customer | `/customer/register.php` | Register a new account |

**Demo tracking number:** `TSDEMO1234`

## 📡 API Example
```
GET http://localhost/tracksys/api/track.php?tracking=TSDEMO1234
```
```json
{
  "success": true,
  "data": {
    "shipment": { "tracking_number": "TSDEMO1234", "status": "in_transit",
                  "status_label": "In Transit", "progress_percent": 60, "...": "..." },
    "history": [ { "status": "in_transit", "location": "Multan Sorting Hub", "...": "..." } ]
  }
}
```

## 📝 Notes
- Bootstrap 5 & QR codes load from CDN - internet needed for styling/QR (logic works offline).
- Change the default admin password before going live, and use HTTPS in production.