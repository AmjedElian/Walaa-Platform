# Walaa: Café Loyalty System ☕

A simple loyalty system for a café, built with **Laravel + Blade + Tailwind CSS** for the PHP2 course (Web Applications Development II) at Al al-Bayt University.

Customers earn points with every order through a one-time QR code (max 3 points), then spend their points on rewards. The cashier confirms rewards by scanning the customer's reward QR.

## Team
| Member | Part |
|---|---|
| Amjad Elian (leader) | Project setup, routes, sample data, theme, layouts, icons, 404 page |
| Member 2 | Cashier: Generate QR |
| Member 3 | Cashier: Rewards |
| Member 4 | Customer: Home + Scan |
| Member 5 | Customer: Login + Reward QR |

## Environment
| Tool | Version |
|---|---|
| PHP | 8.x.x |
| Laravel | 12.x.x |
| Composer | 2.x.x |
| Node.js | 22.x.x |
| Laravel Herd | 1.x.x |

## Installation
```bash
git clone https://github.com/AmjedElian/Walaa-Platform.git
cd Walaa-Platform
composer install
copy .env.example .env        # macOS / Linux: cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
herd link walaa
```
Open: **http://walaa.test**

During development, keep this running in a separate terminal:
```bash
npm run dev
```

## Routes (Phase 1)
| Method | URL | Name | Controller@method |
|---|---|---|---|
| GET | `/` | `home` | redirects to `/login` |
| GET | `/login` | `login` | `CustomerLoginController@show` |
| GET | `/cashier/qr` | `cashier.qr` | `CashierQrController@index` |
| GET | `/cashier/rewards` | `cashier.rewards` | `CashierRewardController@index` |
| GET | `/me` | `customer.home` | `CustomerHomeController@index` |
| GET | `/me/scan` | `customer.scan` | `CustomerHomeController@scan` |
| GET | `/me/rewards/{id}` | `customer.reward` | `CustomerRewardController@show` (dynamic) |

## Demo steps
1. Open `/login` → press **Continue**
2. `/me` → see points and rewards → press **Get it** on Free Latte
3. `/me/rewards/1` → reward QR · try `/me/rewards/99` → custom 404
4. Open `/cashier/qr` → sample order and generated QR
5. Switch to the **Rewards** tab → rewards list and scan panel

## Project structure
```
app/Support/SampleData.php        ← temporary sample data (Phase 1)
resources/css/app.css             ← Tailwind theme (café colors, fonts)
resources/views/layouts/          ← base, cashier, customer
resources/views/components/       ← reusable Blade components
resources/views/errors/404.blade.php
```

> **Phase 1:** all data comes from `App\Support\SampleData`. In Phase 2 it will be replaced by a database (migrations, Eloquent models).

## AI usage
AI tools (Claude) were used for explanations, design suggestions and parts of the starter code. All code was reviewed, tested and is understood by the team member who submitted it.