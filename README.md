# 🏆 Esports Hub - Complete Tournament Management Platform

A comprehensive web application for managing esports and sports tournaments with advanced features including wallet system, image management, tournament scheduling, and real-time payment processing.

## ✨ Features

### 🎮 User Features
- **Authentication**: Signup, login, password reset, profile management with profile pictures
- **Tournament Discovery**: Browse, search, and filter tournaments with visual banners
- **Registration**: Solo and team tournament registration with wallet payments
- **Wallet System**: Add money via PayPal, Visa/Mastercard, bKash, Nagad (no OTP required)
- **Dashboard**: Personal dashboard with tournament history, wallet balance, and stats
- **Tournament Schedule**: View match schedules, brackets, and live results
- **Leaderboard**: View rankings and player statistics
- **Profile Management**: Upload profile pictures, manage personal information
- **Responsive Design**: Mobile-first design with dark/light mode support

### 👨‍💼 Admin Features
- **Tournament Management**: Create, edit, and manage tournaments with banner images
- **User Management**: Manage users, teams, and registrations with role-based access
- **Payment Processing**: Complete payment system with wallet integration
- **Wallet Management**: Add money to user wallets, manage transactions
- **Schedule Management**: Create tournament schedules, manage matches and brackets
- **Image Management**: Upload and manage tournament banners, game logos
- **Analytics**: Revenue reports, participation statistics, transaction history
- **Content Management**: FAQ, support tickets, settings, activity logs

### 💰 Payment System
- **Wallet Integration**: Users can add money to their wallet
- **Multiple Payment Methods**: PayPal, Visa/Mastercard, bKash, Nagad
- **Tournament Payments**: Pay entry fees using wallet balance
- **Admin Wallet Management**: Admins can add money to user wallets
- **Transaction History**: Complete transaction tracking and reporting
- **PDF Invoices**: Generate and download payment invoices

### 🖼️ Image Management
- **Profile Pictures**: Upload and manage user profile photos
- **Tournament Banners**: Dynamic tournament header images
- **Game Logos**: Visual game representation
- **Auto-Resizing**: Automatic thumbnail and multiple size generation
- **Security**: Protected upload directories with validation

### 📅 Tournament Scheduling
- **Match Management**: Create and manage tournament matches
- **Bracket System**: Visual tournament brackets and progression
- **Schedule Phases**: Registration, qualifiers, knockout, finals
- **Live Results**: Real-time match score updates
- **Admin Controls**: Complete tournament schedule management

## 🚀 Quick Start

### Prerequisites

#### Required Software
- **PHP 7.4+** (PHP 8.0+ recommended)
- **MySQL 5.7+** or **MariaDB 10.3+**
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **XAMPP/WAMP/LAMP** (recommended for local development)

#### PHP Extensions Required
- `pdo_mysql` - Database connectivity
- `gd` - Image processing and resizing
- `fileinfo` - File type validation
- `json` - JSON data handling
- `mbstring` - String manipulation
- `openssl` - Security and encryption

#### Server Requirements
- **Memory**: Minimum 256MB, Recommended 512MB+
- **Storage**: 100MB+ for application, additional for uploads
- **Upload Limits**: 5MB+ for image uploads
- **File Permissions**: Write access to `uploads/` directory

### Installation

#### 1. **Download and Setup**
```bash
# Download the project
git clone https://github.com/yourusername/esportify.git
# Or download ZIP and extract

# Navigate to your web server directory
cd C:\xampp\htdocs\esportify  # For XAMPP
# OR
cd C:\wamp64\www\esportify    # For WAMP
# OR
cd /var/www/html/esportify    # For Linux
```

#### 2. **Configure Database**
Edit `config/database.php` with your database credentials:
```php
$host = 'localhost';
$dbname = 'esportify';
$username = 'root';
$password = '';  // Update with your MySQL password
$charset = 'utf8mb4';
```

#### 3. **Set File Permissions** (Linux/Mac)
```bash
chmod 755 uploads/
chmod 755 uploads/profile/
chmod 755 uploads/tournaments/
chmod 755 uploads/games/
chmod 755 uploads/teams/
chmod 755 uploads/general/
```

#### 4. **Initialize Database**
1. Open your browser and navigate to: `http://localhost/esportify/setup.php`
2. This will create all necessary tables and sample data
3. Default admin credentials: `admin@esportify.com` / `admin123`

#### 5. **Setup Image Uploads**
1. Navigate to: `http://localhost/esportify/setup-image-uploads.php`
2. This will create upload directories and security files
3. Verify upload permissions are working

#### 6. **Update Database Schema** (if needed)
1. Run: `http://localhost/esportify/update-schedule-tables.php`
2. This adds tournament scheduling and match management tables

#### 7. **Start Using**
- Visit `http://localhost/esportify/` to see the homepage
- Register a new account or use the admin account to explore
- Test the wallet system and image uploads

## 📁 Project Structure

```
esportify/
├── config/
│   └── database.php              # Database configuration
├── database/
│   └── schema.sql                # Complete database schema
├── includes/
│   ├── functions.php             # Helper functions and utilities
│   ├── navbar.php               # Navigation component
│   ├── footer.php               # Footer component
│   ├── image-upload.php         # Image processing functions
│   └── payment-simulator.php    # Payment simulation system
├── admin/                       # Admin dashboard
│   ├── dashboard.php            # Admin overview
│   ├── tournaments.php          # Tournament management
│   ├── users.php               # User management
│   ├── registrations.php       # Registration management
│   ├── payments.php            # Payment management
│   ├── wallet-management.php   # Wallet management
│   ├── schedule-management.php # Tournament scheduling
│   ├── tournament-images.php   # Image management
│   └── settings.php            # System settings
├── assets/
│   ├── js/
│   │   └── image-upload.js     # Image upload component
│   └── images/                 # Default images and assets
├── uploads/                    # User uploaded files
│   ├── profile/               # Profile pictures
│   ├── tournaments/           # Tournament banners
│   ├── games/                 # Game logos
│   ├── teams/                 # Team logos
│   ├── general/               # General images
│   └── .htaccess              # Security configuration
├── index.php                  # Homepage
├── login.php                  # User login
├── signup.php                 # User registration
├── profile.php                # User profile management
├── tournaments.php            # Tournament listing
├── tournament-detail.php      # Tournament details
├── tournament-schedule.php    # Tournament schedule view
├── dashboard.php              # User dashboard
├── checkout.php               # Tournament payment
├── payment-success.php        # Payment confirmation
├── my-tournaments.php         # User's tournaments
├── leaderboard.php            # Public leaderboard
├── wallet-topup.php           # Wallet top-up
├── upload-image.php           # Image upload endpoint
├── generate-invoice.php       # PDF invoice generation
├── setup.php                  # Database setup
├── setup-image-uploads.php    # Image system setup
├── update-schedule-tables.php # Schema updates
└── README.md                  # This file
```

## 🎮 Supported Games

The platform comes pre-configured with popular esports games:
- Counter-Strike 2
- Valorant
- League of Legends
- Dota 2
- Fortnite
- Rocket League
- FIFA 24
- Call of Duty
- Apex Legends
- Overwatch 2

## 🛠️ Technology Stack

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Database management
- **PDO** - Database abstraction layer
- **TCPDF** - PDF generation for invoices

### Frontend
- **HTML5** - Semantic markup
- **Tailwind CSS** - Utility-first CSS framework
- **JavaScript (ES6+)** - Interactive functionality
- **Font Awesome** - Icon library
- **Fetch API** - AJAX requests

### Payment Integration
- **PayPal** - Payment processing
- **Visa/Mastercard** - Card payments
- **bKash/Nagad** - Mobile payments
- **Wallet System** - Internal payment management

### Image Processing
- **GD Extension** - Image manipulation
- **File Upload** - Secure file handling
- **Image Resizing** - Automatic optimization
- **Thumbnail Generation** - Multiple sizes

## 📱 Responsive Design

- **Mobile First**: Optimized for mobile devices
- **Tablet Support**: Responsive design for tablets
- **Desktop**: Full-featured desktop experience
- **Dark Mode**: Toggle between light and dark themes
- **Touch Friendly**: Optimized for touch interactions

## 🔧 Configuration

### Database Settings
Edit `config/database.php` to match your database configuration.

### Payment Gateways
Configure payment gateways in the admin panel under Settings.

### Image Upload Settings
- Maximum file size: 5MB
- Allowed formats: JPEG, PNG, GIF, WebP
- Auto-resize: Enabled
- Security: .htaccess protection

### Email Settings
Update email configuration in `includes/functions.php` for notifications.

## 🚧 Development Status

### ✅ Completed Features
- [x] Complete user authentication system
- [x] Tournament management with images
- [x] Wallet system with multiple payment methods
- [x] Profile picture uploads
- [x] Tournament banner management
- [x] Tournament scheduling and brackets
- [x] Match management system
- [x] PDF invoice generation
- [x] Admin dashboard with full management
- [x] Responsive design with dark mode
- [x] Image upload and processing
- [x] Payment simulation system
- [x] Transaction history and reporting
- [x] Role-based access control
- [x] Activity logging system

### 🔄 Current Features
- [x] Real-time wallet transactions
- [x] Dynamic tournament schedules
- [x] Image gallery management
- [x] Advanced admin controls
- [x] Mobile-optimized interface

### 📋 Future Enhancements
- [ ] Real-time notifications
- [ ] Live tournament streaming
- [ ] Mobile app API
- [ ] Advanced analytics dashboard
- [ ] Social features and chat
- [ ] Tournament broadcasting
- [ ] Advanced reporting tools

## 🧪 Testing

### Test Scripts Available
- `test-wallet-system.php` - Test wallet functionality
- `test-admin-panel.php` - Test admin features
- `test-payment-system.php` - Test payment processing
- `test-image-upload.php` - Test image uploads

### Manual Testing Checklist
1. **User Registration & Login**
2. **Profile Picture Upload**
3. **Wallet Top-up Process**
4. **Tournament Registration & Payment**
5. **Admin Panel Access**
6. **Tournament Image Management**
7. **Schedule Creation & Management**
8. **PDF Invoice Generation**

## 🔒 Security Features

- **Password Hashing**: bcrypt encryption
- **SQL Injection Protection**: PDO prepared statements
- **XSS Prevention**: Input sanitization
- **File Upload Security**: Type validation and .htaccess protection
- **Session Management**: Secure session handling
- **Role-Based Access**: Admin/user permission system
- **Activity Logging**: Complete audit trail

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Make your changes
4. Test thoroughly
5. Commit your changes (`git commit -m 'Add amazing feature'`)
6. Push to the branch (`git push origin feature/amazing-feature`)
7. Submit a pull request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🆘 Support

For support and questions:
- **Email**: support@esportify.com
- **Documentation**: [GitHub Wiki](https://github.com/yourusername/esportify/wiki)
- **Issues**: [GitHub Issues](https://github.com/yourusername/esportify/issues)
- **Discord**: [Community Server](https://discord.gg/esportify)

## 🎯 Roadmap

### Phase 1 ✅ (Completed)
- Core tournament management
- User authentication and profiles
- Wallet system and payments
- Image management
- Admin dashboard
- Tournament scheduling

### Phase 2 🔄 (In Progress)
- Real-time notifications
- Advanced analytics
- Mobile optimization
- API development

### Phase 3 📋 (Planned)
- Live streaming integration
- Mobile applications
- Social features
- Advanced tournament formats
- Internationalization

## 🏆 Features Showcase

### For Tournament Organizers
- Create tournaments with custom banners
- Manage registration and payments
- Schedule matches and track results
- Generate revenue reports
- Manage user wallets and transactions

### For Players
- Browse tournaments with visual appeal
- Register with wallet payments
- Upload profile pictures
- View tournament schedules and brackets
- Track personal statistics

### For Admins
- Complete platform management
- User role management
- Financial oversight
- Content management
- System configuration

---

**Built with ❤️ for the gaming community**

*Esports Hub - Where tournaments come to life!*