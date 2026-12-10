<div align="center">

# 📦 TrackSys

### A Complete Courier & Shipment Tracking System

**Track parcels in real-time - Public Tracking • Admin Panel • Customer Portal • REST API**

[![PHP](https://img.shields.io/badge/PHP-%3E%3D%207.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](LICENSE)

[![Stars](https://img.shields.io/github/stars/khdxsohee/TrackSys?style=flat-square&color=yellow)](https://github.com/khdxsohee/TrackSys/stargazers)
[![Forks](https://img.shields.io/github/forks/khdxsohee/TrackSys?style=flat-square&color=blue)](https://github.com/khdxsohee/TrackSys/network/members)
[![Issues](https://img.shields.io/github/issues/khdxsohee/TrackSys?style=flat-square&color=red)](https://github.com/khdxsohee/TrackSys/issues)
[![Last Commit](https://img.shields.io/github/last-commit/khdxsohee/TrackSys?style=flat-square&color=green)](https://github.com/khdxsohee/TrackSys/commits/main)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg?style=flat-square)](https://github.com/khdxsohee/TrackSys/pulls)

[🚀 Getting Started](#-getting-started) •
[✨ Features](#-features) •
[📸 Screenshots](#-screenshots) •
[📡 API Docs](#-rest-api-documentation) •
[🤝 Contributing](#-contributing)

</div>

---

## 📖 About The Project

**TrackSys** is a full-featured, lightweight **courier and shipment tracking system** built with **core PHP, MySQL, and Bootstrap 5** - no frameworks, no Composer, no build tools. Drop it into XAMPP/WAMP/LAMP, import two SQL files, and you have a production-ready tracking platform.

It ships with **four modules in one codebase**:

| Module | Who is it for? | What can they do? |
|--------|----------------|-------------------|
| 🌍 **Public Tracking** | Anyone (no login) | Track any parcel by tracking number, view live timeline, progress bar & QR code |
| 🛡️ **Admin Panel** | Courier company staff | Create shipments, update statuses & locations, manage customers, view analytics, export CSV, print labels |
| 👤 **Customer Portal** | Registered customers | Book pickups online with live cost estimation, manage & track their own shipments |
| 📡 **REST API** | Developers | Integrate real-time tracking into websites, mobile apps or third-party systems via JSON |

Whether you're running a small courier startup, a local delivery service, or building a final-year project - TrackSys gives you the complete workflow out of the box.

---

## 📑 Table of Contents

- [About The Project](#-about-the-project)
- [Features](#-features)
- [Screenshots](#-screenshots)
- [Tech Stack](#-tech-stack)
- [How It Works](#-how-it-works)
- [Project Structure](#-project-structure)
- [Database Schema](#-database-schema)
- [Getting Started](#-getting-started)
- [Default Credentials & Demo Data](#-default-credentials--demo-data)
- [Usage Guide](#-usage-guide)
- [Shipment Lifecycle](#-shipment-lifecycle)
- [Pricing & ETA Logic](#-pricing--eta-logic)
- [REST API Documentation](#-rest-api-documentation)
- [Security](#-security)
- [Troubleshooting & FAQ](#-troubleshooting--faq)
- [Roadmap](#-roadmap)
- [Contributing](#-contributing)
- [License](#-license)
- [Author](#-author)

---

## ✨ Features

### 🌍 Public Tracking (no login required)
- 🔎 **Instant tracking** by unique tracking number (format: `TS` + 8 characters, e.g. `TS1A2B3C4D`)
- 📍 **Live status timeline** - every scan/event with location, description & human-readable timestamps ("6 hours ago")
- 📊 **Visual progress bar** across the 5 delivery stages
- ⏱️ **Auto-refresh every 60 seconds** - the page updates itself while the parcel moves
- 🚨 **Delayed-shipment detection** - automatic "Delayed" badge when ETA has passed
- 🔳 **QR code** on every result - scan with a phone to open the tracking page
- 🔗 **One-click "Copy Tracking Link"** for sharing via WhatsApp/SMS/email
- 📱 Fully **responsive** - works on mobile, tablet & desktop

### 🛡️ Admin Panel
- 🔐 Secure login (bcrypt) with **auto-created default admin** on first run - zero manual SQL hashing
- 📊 **Analytics dashboard**: total shipments, in-progress, delivered, revenue & customer count
- 📈 **Status breakdown chart** - percentage distribution of every shipment stage
- ➕ **Create shipments** - walk-in or linked to a registered customer (auto-fills sender details)
- 🔄 **Update status + current location + customer-facing description** in one click - instantly visible on the public page, customer portal & API
- 🧾 **Printable shipping labels** with QR code, sender/receiver blocks, weight, service & cost (print-optimized CSS)
- 🗂️ **Shipment management**: search (tracking #, sender, receiver, phone), status filter & pagination
- 📤 **CSV export** of shipments - respects your active search/filters
- 👥 **Customer management**: view shipment counts & total spend per customer, search, delete (shipments are safely kept)
- 🗑️ Delete shipments with confirmation (full history cascades automatically)

### 👤 Customer Portal
- 📝 **Self-registration & login** with validation (unique email, password confirmation, min length)
- 🚚 **Book pickups online** - sender details auto-filled from profile
- 💰 **Live cost estimator** - price updates in real-time as you change weight/service (JavaScript)
- 📦 **"My Shipments" dashboard** with personal stats: total / active / delivered
- 🔍 One-click tracking for every shipment

### 📡 REST API
- `GET /api/track.php?tracking=NUMBER` → clean **JSON** response
- 🌐 **CORS enabled** (`Access-Control-Allow-Origin: *`) - call it from any frontend or mobile app
- 📦 Returns shipment details **plus full event history**, status label, progress % and delayed flag
- ⚠️ Proper HTTP status codes (`200`, `400`, `404`) with meaningful error messages

### ⚙️ Smart Automation
- 🎲 **Unique tracking numbers** generated automatically (collision-checked)
- 🧮 **Automatic shipping cost**: base fee + weight × service rate
- 📅 **Automatic ETA** based on service type (Overnight = 1 day, Express = 2, Standard = 5)
- 🧭 **Base URL auto-detection** - works in any subfolder (`/tracksys`, `/courier`, domain root…) with zero config

---

## 📸 Screenshots

<img width="1366" height="768" alt="Screenshot (95)" src="https://github.com/user-attachments/assets/ef5bcf17-4c06-4981-ac68-ae9503b43438" />

<img width="1366" height="768" alt="Screenshot (97)" src="https://github.com/user-attachments/assets/6062976e-7b8a-424b-b8c6-ccad5ae3d83b" />

<img width="1366" height="768" alt="Screenshot (96)" src="https://github.com/user-attachments/assets/0b5652be-4347-4fdd-8e1e-9f21757208bf" />

<img width="1366" height="768" alt="Screenshot (98)" src="https://github.com/user-attachments/assets/cb2847c2-2941-4c5e-aa72-a249bf961cd9" />


---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | PHP ≥ 7.4 (tested on PHP 8.x) - pure core PHP, no framework |
| **Database** | MySQL 5.7+ / MariaDB 10.3+ (InnoDB, utf8mb4) via **PDO** |
| **Frontend** | Bootstrap 5.3, Bootstrap Icons, vanilla JavaScript |
| **QR Codes** | goQR.me API (`api.qrserver.com`) |
| **Auth** | PHP Sessions + `password_hash()` / `password_verify()` (bcrypt) |
| **Server** | Apache (XAMPP / WAMP / LAMP / Laragon) |

> 💡 **Zero dependencies** - no Composer, no npm, no build step. Bootstrap & QR load from CDN (internet needed only for styling/QR; all logic works offline).

---

## 🔄 How It Works

```mermaid
flowchart LR
    A[👤 Customer books pickup<br/>or 🛡️ Admin creates shipment] --> B[(MySQL<br/>shipments + tracking_events)]
    B --> C[🛡️ Admin updates status<br/>+ location + description]
    C --> B
    B --> D[🌍 Public tracking page<br/>auto-refresh 60s]
    B --> E[👤 Customer dashboard]
    B --> F[📡 REST API - JSON]
```

**The flow in plain words:**
1. A shipment is created (by admin or by a customer booking a pickup) → a unique tracking number is generated.
2. Every status change by the admin is written to `tracking_events` - an immutable, timestamped history.
3. The public page, customer portal and API all read the same live data - update once, visible everywhere.

---

## 📂 Project Structure

```
TrackSys/
├── admin/                      # 🛡️ Admin panel (session-protected)
│   ├── login.php               #    Login + auto-seeds default admin on first run
│   ├── logout.php              #    Destroy admin session
│   ├── index.php               #    Dashboard: stats, revenue, status breakdown
│   ├── shipments.php           #    List + search + filter + pagination + CSV export
│   ├── shipment_add.php        #    Create shipment (auto cost/ETA, link customer)
│   ├── shipment_view.php       #    Details, printable label, timeline, status update, delete
│   └── customers.php           #    Customer list, spend stats, search, delete
│
├── api/                        # 📡 Public REST API
│   └── track.php               #    GET ?tracking=NUMBER → JSON (CORS enabled)
│
├── customer/                   # 👤 Customer portal (session-protected)
│   ├── register.php            #    Sign up with validation
│   ├── login.php               #    Login (bcrypt verify)
│   ├── logout.php              #    Destroy customer session
│   ├── index.php               #    My Shipments + personal stats
│   └── book.php                #    Book pickup + live cost estimator
│
├── screenshots/                # 📸 UI screenshots used in this README
├── config.php                  # ⚙️ DB connection, helpers, auth, CSRF, shared layout
├── database.sql                # 🗄️ Main schema + demo shipment (import 1st)
├── admin_table.sql             # 🗄️ Admins table (import 2nd)
├── index.php                   # 🌍 Public tracking page (landing + results)
├── LICENSE                     # 📄 MIT License
└── README.md                   # 📖 You are here
```

---

## 🗄 Database Schema

**Database:** `tracksys` (utf8mb4) - 4 tables:

### `customers`
| Column | Type | Notes |
|--------|------|-------|
| `id` | INT, PK, AI | |
| `name` | VARCHAR(100) | required |
| `email` | VARCHAR(150) | **UNIQUE** - login identifier |
| `phone` | VARCHAR(30) | optional |
| `password` | VARCHAR(255) | bcrypt hash |
| `address` | TEXT | default pickup address |
| `created_at` | TIMESTAMP | auto |

### `shipments`
| Column | Type | Notes |
|--------|------|-------|
| `id` | INT, PK, AI | |
| `tracking_number` | VARCHAR(20) | **UNIQUE**, e.g. `TS1A2B3C4D` |
| `customer_id` | INT, FK → customers | `NULL` for walk-ins; `ON DELETE SET NULL` |
| `sender_*` / `receiver_*` | name, phone, address | receiver name & address required |
| `origin_city` / `destination_city` | VARCHAR(100) | route |
| `weight_kg` | DECIMAL(8,2) | min 0.5 |
| `service_type` | VARCHAR(20) | `standard` / `express` / `overnight` |
| `shipping_cost` | DECIMAL(10,2) | auto-calculated (overridable by admin) |
| `status` | VARCHAR(30) | see [Shipment Lifecycle](#-shipment-lifecycle) |
| `current_location` | VARCHAR(150) | last scanned location |
| `estimated_delivery` | DATE | auto ETA |
| `notes` | TEXT | instructions |
| `created_at` / `updated_at` | TIMESTAMP | auto-managed |

### `tracking_events` (immutable history)
| Column | Type | Notes |
|--------|------|-------|
| `id` | INT, PK, AI | |
| `shipment_id` | INT, FK → shipments | **`ON DELETE CASCADE`** |
| `status` | VARCHAR(30) | status at this event |
| `location` | VARCHAR(150) | where it happened |
| `description` | VARCHAR(255) | customer-facing message |
| `created_at` | TIMESTAMP | when it happened |

### `admins`
| Column | Type | Notes |
|--------|------|-------|
| `id` | INT, PK, AI | |
| `username` | VARCHAR(50) | **UNIQUE** |
| `password` | VARCHAR(255) | bcrypt hash |
| `full_name` | VARCHAR(100) | display name |
| `created_at` | TIMESTAMP | auto |

---

## 🚀 Getting Started

### Prerequisites

- **PHP ≥ 7.4** with `pdo_mysql` extension (enabled by default in XAMPP)
- **MySQL / MariaDB**
- **Apache** - easiest via [XAMPP](https://www.apachefriends.org/), WAMP, Laragon or LAMP

### Installation

**1️⃣ Clone the repository** into your web root:

```bash
# XAMPP example (Windows)
cd C:/xampp/htdocs
git clone https://github.com/khdxsohee/TrackSys.git tracksys
```

Or download the ZIP (**Code → Download ZIP**) and extract it as `htdocs/tracksys`.

**2️⃣ Start Apache & MySQL** from your control panel.

**3️⃣ Import the database** via [phpMyAdmin](http://localhost/phpmyadmin) → *Import* tab, **in this order**:

| Order | File | What it does |
|:---:|------|--------------|
| 1 | `database.sql` | Creates `tracksys` DB + `customers`, `shipments`, `tracking_events` + demo shipment |
| 2 | `admin_table.sql` | Creates the `admins` table |

**4️⃣ Configure the database connection** (only if your credentials differ) in `config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'tracksys');
define('DB_USER', 'root');
define('DB_PASS', '');        // set your MySQL password here
```

> ✅ **No base-URL configuration needed** - TrackSys auto-detects the folder it runs in.

**5️⃣ Open the app:**

```
http://localhost/tracksys/
```

That's it - you're live! 🎉

---

## 🔑 Default Credentials & Demo Data

| Role | URL | Username / Email | Password |
|------|-----|------------------|----------|
| 🛡️ **Admin** | `/admin/login.php` | `admin` | `admin123` |
| 👤 **Customer** | `/customer/register.php` | *register your own* | *your choice* |

> 🪄 The default admin is **auto-created securely on the first visit** to the admin login page (hashed with bcrypt at runtime - no plaintext hashes in SQL).
>
> ⚠️ **Change the default admin password before deploying publicly!**

**🧪 Demo tracking number:** `TSDEMO1234` - a pre-seeded shipment (Lahore → Karachi, currently *In Transit* at Multan Sorting Hub) so you can test the public page, timeline & API immediately:

```
http://localhost/tracksys/index.php?tracking=TSDEMO1234
http://localhost/tracksys/api/track.php?tracking=TSDEMO1234
```

---

## 📖 Usage Guide

### 🛡️ As an Admin
1. Login at `/admin/login.php` (`admin` / `admin123`).
2. **New Shipment** → fill sender/receiver, route, weight & service. Cost & ETA are calculated automatically; optionally link a registered customer (sender fields auto-fill).
3. Open any shipment → **Update Status**: choose the new stage, set the current location and a customer-facing description → the public timeline, customer portal and API update **instantly**.
4. **Print Label** → a clean, QR-coded shipping label (navigation & forms are hidden automatically when printing).
5. **Export CSV** from the shipments list - your active search & status filters are applied to the export too.

### 👤 As a Customer
1. Register at `/customer/register.php`.
2. **Book Pickup** → enter receiver & parcel details; watch the price update live as you change weight/service.
3. Get your tracking number instantly; track it from **My Shipments** or share the public link.

### 🌍 As a Visitor
1. Open the homepage, enter a tracking number (try `TSDEMO1234`).
2. View the progress bar, full history, QR code - the page refreshes itself every 60 seconds.

---

## 🚦 Shipment Lifecycle

| Status | Label shown | Progress |
|--------|------------|:---:|
| `pending` | Pending Pickup | 20% |
| `picked_up` | Picked Up | 40% |
| `in_transit` | In Transit | 60% |
| `out_for_delivery` | Out for Delivery | 80% |
| `delivered` | Delivered ✅ | 100% |
| `cancelled` | Cancelled ❌ | - |
| `returned` | Returned ↩️ | - |

```mermaid
flowchart LR
    P[pending] --> PU[picked_up] --> IT[in_transit] --> OFD[out_for_delivery] --> D[delivered]
    P -.-> C[cancelled]
    IT -.-> R[returned]
```

🚨 Any shipment past its `estimated_delivery` date that isn't delivered/cancelled/returned automatically gets a **Delayed** badge everywhere (public page, admin lists, customer dashboard & API).

---

## 🧮 Pricing & ETA Logic

Both are computed server-side (client estimates are never trusted):

```
shipping_cost = 5.00 (base fee) + max(0.5, weight_kg) × service_rate
```

| Service | Rate / kg | Delivery ETA | Example: 2 kg |
|---------|:--------:|:------------:|:-------------:|
| Standard | $3.00 | 5 days | $11.00 |
| Express | $5.50 | 2 days | $16.00 |
| Overnight | $9.00 | 1 day | $23.00 |

> 🛠️ Rates & ETA days are simple arrays in `config.php` (`shippingCost()` / `etaDays()`) - change them in one place. Admins can override the final cost per shipment.

---

## 📡 REST API Documentation

### Track a Shipment

```http
GET /api/track.php?tracking={tracking_number}
```

| Parameter | Required | Description |
|-----------|:---:|-------------|
| `tracking` (or `tracking_number`) | ✅ | The shipment's tracking number, e.g. `TSDEMO1234` |

**Headers:** `Content-Type: application/json` • `Access-Control-Allow-Origin: *`

#### ✅ Success - `200 OK`

```json
{
  "success": true,
  "data": {
    "shipment": {
      "tracking_number": "TSDEMO1234",
      "sender_name": "Ali Traders",
      "receiver_name": "John Smith",
      "receiver_address": "House 12, Street 5, Karachi",
      "origin_city": "Lahore",
      "destination_city": "Karachi",
      "weight_kg": "2.50",
      "service_type": "express",
      "shipping_cost": "18.75",
      "status": "in_transit",
      "status_label": "In Transit",
      "current_location": "Multan Sorting Hub",
      "estimated_delivery": "2026-12-12",
      "progress_percent": 60,
      "delayed": false,
      "created_at": "2026-12-07 10:15:00",
      "updated_at": "2026-12-10 04:15:00"
    },
    "history": [
      {
        "status": "in_transit",
        "status_label": "In Transit",
        "location": "Multan Sorting Hub",
        "description": "Arrived at sorting facility",
        "time": "2026-12-10 04:15:00"
      },
      {
        "status": "picked_up",
        "status_label": "Picked Up",
        "location": "Lahore",
        "description": "Parcel picked up by courier agent",
        "time": "2026-12-08 10:15:00"
      }
    ]
  }
}
```

#### ❌ Errors

| HTTP Code | Body | When |
|:---:|------|------|
| `400` | `{"success": false, "message": "Missing required parameter: tracking"}` | No tracking number supplied |
| `404` | `{"success": false, "message": "Shipment not found"}` | Unknown tracking number |

#### Examples

**cURL**
```bash
curl "http://localhost/tracksys/api/track.php?tracking=TSDEMO1234"
```

**JavaScript (fetch)**
```js
const res = await fetch("http://localhost/tracksys/api/track.php?tracking=TSDEMO1234");
const { success, data } = await res.json();
if (success) console.log(data.shipment.status_label, data.shipment.progress_percent + "%");
```

> 🔒 The API only exposes safe, public fields - customer emails, passwords and internal IDs are never returned.

---

## 🔐 Security

| Threat | Protection |
|--------|-----------|
| SQL Injection | **PDO prepared statements** everywhere - no raw user input in queries |
| Password theft | **bcrypt** via `password_hash()` / `password_verify()` - never plaintext |
| CSRF | Per-session **CSRF tokens** validated on every POST form (`hash_equals`) |
| XSS | All output escaped with `htmlspecialchars()` (`e()` helper) |
| Session hijacking | Session-based auth guards (`requireAdmin()` / `requireCustomer()`) on every protected page |
| Data exposure | API selects only public columns explicitly |

**Production checklist:**
- [ ] Change the default admin password
- [ ] Set a strong MySQL password & update `config.php`
- [ ] Serve over **HTTPS**
- [ ] Disable `display_errors` in `php.ini`
- [ ] Keep regular database backups

---

## 🧯 Troubleshooting & FAQ

<details>
<summary><b>❌ "Database connection failed" on every page</b></summary>

Import `database.sql` first in phpMyAdmin, then verify `DB_USER` / `DB_PASS` in `config.php` match your MySQL setup (XAMPP default: `root` with an empty password).
</details>

<details>
<summary><b>❌ "Admin table missing" on the admin login page</b></summary>

You skipped step 2 - import `admin_table.sql` after `database.sql`.
</details>

<details>
<summary><b>❌ Admin login says "Invalid username or password"</b></summary>

The default admin (`admin` / `admin123`) is created automatically on the **first visit** to `admin/login.php` when the `admins` table is empty. If you changed it and forgot it, delete all rows from `admins` and revisit the login page to re-seed.
</details>

<details>
<summary><b>❌ Page looks unstyled / QR codes don't load</b></summary>

Bootstrap and QR codes load from CDN - you need an internet connection for styling and QR images. All tracking logic works fully offline.
</details>

<details>
<summary><b>❌ 404 on links when I renamed the folder</b></summary>

Nothing to fix - the base URL is auto-detected from the script path. Just make sure you're opening the app through `http://localhost/...` (Apache), not by double-clicking PHP files.
</details>

<details>
<summary><b>💱 How do I change the currency from $ to Rs / PKR?</b></summary>

Search for `$` in the view files and replace the symbol, or wrap it in a helper. Rates themselves live in `shippingCost()` inside `config.php`.
</details>

---

## 🗺 Roadmap

- [ ] 📧 Email / SMS notifications on status changes
- [ ] 🌐 Multi-language support (English / Urdu)
- [ ] 🧑‍💼 Multiple admin accounts & role permissions
- [ ] 📍 Live map integration (Google Maps / Leaflet) for current location
- [ ] 💳 Online payment gateway for customer bookings
- [ ] 📱 Progressive Web App (PWA) with push notifications
- [ ] 🔑 API keys & rate limiting for the public API
- [ ] 🌙 Dark mode
- [ ] 📦 Bulk shipment import via CSV
- [ ] 🧾 PDF invoices & receipts

Have an idea? [Open an issue](https://github.com/khdxsohee/TrackSys/issues) - feature requests are welcome!

---

## 🤝 Contributing

Contributions make the open-source community amazing - **any contribution you make is greatly appreciated**. 💙

1. **Fork** the repository
2. Create your feature branch:
   ```bash
   git checkout -b feature/AmazingFeature
   ```
3. Commit your changes:
   ```bash
   git commit -m "Add some AmazingFeature"
   ```
4. Push to the branch:
   ```bash
   git push origin feature/AmazingFeature
   ```
5. Open a **Pull Request**

**Guidelines:** keep it framework-free (core PHP), use prepared statements for every query, escape all output with `e()`, and add CSRF checks to new POST forms.

🐛 Found a bug? [Report it here](https://github.com/khdxsohee/TrackSys/issues/new) with steps to reproduce.

---

## 📄 License

Distributed under the **MIT License** - free for personal and commercial use. See [`LICENSE`](LICENSE) for the full text.

```
Copyright (c) 2026 Khalid (khdxsohee)
```

---

## 👨‍💻 Author

<div align="center">

**Khalid | Halcyonx**

[![GitHub](https://img.shields.io/badge/GitHub-khdxsohee-181717?style=for-the-badge&logo=github)](https://github.com/khdxsohee)

*Building simple, practical tools that just work.*

</div>

---

## ⭐ Support

If TrackSys helped you - whether it's your business, your coursework, or your learning journey - please **give it a star** ⭐ and share it with others. It motivates further development!

[![Star History Chart](https://api.star-history.com/svg?repos=khdxsohee/TrackSys&type=Date)](https://star-history.com/#khdxsohee/TrackSys&Date)

---

<div align="center">

**[⬆ Back to Top](#-tracksys)**

Made with ❤️ and PHP by [khdxsohee](https://github.com/khdxsohee)

</div>
