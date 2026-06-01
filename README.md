# 🏨 Booking & Billing System

A modern Laravel-based hotel booking and billing management system with **Soft UI Dashboard** design.

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue)
![License](https://img.shields.io/badge/License-MIT-green)

## ✨ Features

- 🔐 **Role-Based Authentication** (Admin, Front Desk, Guest)
- 📊 **Separate Dashboards** for each user role
- 📅 **Booking Management** (Create, Edit, View, Delete)
- 💰 **Automatic & Manual Bill Creation** with smart calculations
- ✏️ **Bill Editing** with real-time total updates
- 💳 **Payment Tracking** and status updates
- 🎨 **Soft UI Dashboard Design** with gradients and modern UI
- 📱 **Responsive Design** for all devices
- 🚀 **Fast & Lightweight** with minimal dependencies

## 🚀 Quick Start

```bash
# Navigate to project
cd booking-billing-system

# Start the server
php artisan serve

# Open browser
http://localhost:8000
```

## 🔐 Demo Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@booking.com | admin123 |
| **Front Desk 1** | frontdesk1@booking.com | frontdesk123 |
| **Front Desk 2** | frontdesk2@booking.com | frontdesk123 |
| **Front Desk 3** | frontdesk3@booking.com | frontdesk123 |
| **Guest** | guest@booking.com | guest123 |

## 📸 Screenshots

### Login Page
Modern login interface with demo credentials display

### Admin Dashboard
- Total bookings overview
- Pending bookings counter
- Revenue tracking
- Recent bookings table

### Front Desk Dashboard
- Today's check-ins/check-outs
- Create new bookings
- Manage all bookings
- Update booking status

### Guest Dashboard
- Personal bookings view
- Payment status tracking
- Booking history

## 🎨 Design System

Built with **Soft UI Dashboard** design language featuring:

- ✅ Gradient backgrounds
- ✅ Modern card designs
- ✅ Font Awesome icons
- ✅ Smooth animations
- ✅ Shadow effects
- ✅ Responsive layouts

## 🛠️ Tech Stack

- **Backend:** Laravel 12
- **Database:** SQLite
- **Frontend:** Blade Templates
- **Design:** Soft UI Dashboard
- **Icons:** Font Awesome 6.0
- **Fonts:** Google Fonts (Open Sans)

## 📋 User Roles & Permissions

### 👨‍💼 Admin
- View all bookings and bills
- Access revenue reports
- System overview dashboard
- **Cannot** create/edit bookings

### 👔 Front Desk Operators
- Create new bookings
- Edit existing bookings
- View all bookings
- Manage bills and payments
- Update payment status

### 👤 Guest
- View personal bookings only
- Check booking status
- View associated bills
- **Cannot** edit bookings

## 📊 Database Structure

```
users
├── id
├── name
├── email
├── password
└── role (admin/front_desk/guest)

bookings
├── id
├── user_id
├── guest_name
├── room_number
├── check_in
├── check_out
├── status
├── room_rate
└── notes

bills
├── id
├── booking_id
├── room_charges
├── additional_charges
├── tax
├── total_amount
├── payment_status
└── payment_method
```

## 🔄 Workflow

1. **Login** → User authenticates with email/password
2. **Dashboard** → Redirected to role-specific dashboard
3. **Create Booking** → Front desk creates booking with guest details
4. **Auto-Generate Bill** → System calculates charges and creates bill
5. **Update Status** → Track booking from pending to checked out
6. **Process Payment** → Update payment status and method

## 💡 Key Features

### Automatic Bill Calculation
```
Number of Nights = Check Out - Check In
Room Charges = Room Rate × Nights
Tax = Room Charges × 10%
Total = Room Charges + Additional + Tax
```

### Status Flow
**Booking:** Pending → Confirmed → Checked In → Checked Out → Cancelled
**Payment:** Unpaid → Partial → Paid

## 📁 Project Structure

```
booking-billing-system/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── BookingController.php
│   │   └── BillController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Booking.php
│   │   └── Bill.php
│   └── Http/Middleware/
│       └── RoleMiddleware.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── layouts/
│   ├── auth/
│   ├── dashboards/
│   ├── bookings/
│   └── bills/
└── routes/
    └── web.php
```

## 🔧 Installation

### Prerequisites
- PHP 8.2+
- Composer
- SQLite

### Steps

1. **Clone or navigate to project**
```bash
cd booking-billing-system
```

2. **Install dependencies** (already done)
```bash
composer install
```

3. **Database setup** (already done)
```bash
php artisan migrate:fresh --seed
```

4. **Start server**
```bash
php artisan serve
```

5. **Access application**
```
http://localhost:8000
```

## 📚 Documentation

- **[QUICK_START.md](QUICK_START.md)** - Get started in 2 minutes
- **[WHATS_NEW.md](WHATS_NEW.md)** - Latest features and updates
- **[BILLING_FEATURES.md](BILLING_FEATURES.md)** - Complete billing guide
- **[SETUP_INSTRUCTIONS.md](SETUP_INSTRUCTIONS.md)** - Detailed setup guide
- **[SYSTEM_OVERVIEW.md](SYSTEM_OVERVIEW.md)** - Architecture details
- **[SOFT_UI_INTEGRATION.md](SOFT_UI_INTEGRATION.md)** - Design system info
- **[UI_FEATURES.md](UI_FEATURES.md)** - UI components guide
- **[BEFORE_AFTER.md](BEFORE_AFTER.md)** - Design transformation
- **[LOGIN_CREDENTIALS.txt](LOGIN_CREDENTIALS.txt)** - Quick credential reference

## 🎯 Common Tasks

### Create a Booking
1. Login as front desk
2. Click "Bookings" → "Create New Booking"
3. Fill in details
4. Submit

### Update Payment
1. Go to "Bills"
2. Click "View" on a bill
3. Update payment status
4. Submit

### Reset Database
```bash
php artisan migrate:fresh --seed
```

## 🔒 Security Features

- ✅ Password hashing
- ✅ CSRF protection
- ✅ Role-based middleware
- ✅ Session management
- ✅ Route protection

## 🌟 Highlights

- **Modern UI** - Soft UI Dashboard design system
- **Role-Based** - Three distinct user roles
- **Automatic Billing** - Bills generated on booking creation
- **Real-time Status** - Track bookings and payments
- **Responsive** - Works on all devices
- **Fast** - Minimal dependencies, optimized performance

## 📝 License

MIT License - feel free to use for personal or commercial projects

## 🤝 Contributing

This is a demo project. Feel free to fork and customize for your needs.

## 📞 Support

Check the documentation files for detailed information about:
- Setup and installation
- User roles and permissions
- Database structure
- UI components
- Design system

---

**Built with ❤️ using Laravel & Soft UI Dashboard**

🚀 **Ready to use!** Just run `php artisan serve` and start managing bookings!
