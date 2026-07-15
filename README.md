# Backbone IP Manager

A Laravel-based web application developed during an internship at **Tunisie Telecom** to manage Backbone IPv4 addressing, router interconnections, and /30 subnet allocation.

## Overview

Backbone IP Manager simplifies the management of IPv4 backbone infrastructure by providing an intuitive interface for:

- Router inventory management
- IPv4 block management
- Automatic /30 subnet generation
- Backbone link management
- IP allocation tracking
- User management with role-based access

---

## Features

### Router Management

- Add, edit and delete routers
- Import routers from Excel
- Store router information:
  - Hostname
  - Router type
  - Loopback address
  - Site
  - Vendor
  - Status

### IPv4 Block Management

- Create IPv4 network blocks
- Automatic generation of /30 subnets
- Display available and used subnets
- Search by IP address or subnet

### Backbone Links

- Create router-to-router links
- Associate each link with a generated /30 subnet
- Track interface information
- Visualize occupied and available addresses

### User Management

- Authentication with Laravel Breeze
- Administrator role
- Standard user role
- Secure login system

---

## Technologies Used

### Backend

- Laravel
- PHP
- MySQL

### Frontend

- Blade
- Bootstrap
- JavaScript

### DevOps

- Docker
- Docker Compose
- Nginx

### Additional Packages

- Laravel Excel
- Breeze Authentication

---

## Project Structure

```
router-inventory-codex/
│
├── docker/
├── src/
│   ├── app/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   └── ...
├── docker-compose.yml
├── Dockerfile
└── README.md
```

---

## Installation

### Clone the repository

```bash
git clone git@github.com:AkreemAouinette/backbone-ip-manager.git
```

### Go to project directory

```bash
cd backbone-ip-manager
```

### Start Docker

```bash
docker-compose up -d --build
```

### Install dependencies

```bash
composer install
```

### Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

### Run migrations

```bash
php artisan migrate
```

---

## Main Modules

- Router Devices
- IP Blocks
- Subnets
- Backbone Links
- Users
- Authentication

---

## Security

- CSRF protection
- Authentication
- Role-based authorization
- Form validation
- Secure password hashing

---

## Screenshots

Screenshots will be added soon.

---

## Future Improvements

- IPv6 support
- Interactive network topology
- Dashboard with statistics
- Automatic IP conflict detection
- REST API
- Audit logs
- Advanced search and filtering

---

## Author

**Akrem Aouinet**

Business Information Systems Student

Tunisie Telecom Internship Project

GitHub: https://github.com/AkreemAouinette

---

## License

This project was developed for educational and internship purposes.
