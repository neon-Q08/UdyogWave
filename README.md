# UdyogWave - Entrepreneurship Education Platform

A comprehensive PHP and MySQL-based website for entrepreneurship education and mentorship services.

## 🌟 Features

### Public Pages
- **Home Page**: Hero section with packages overview, testimonials, and features
- **About Us**: Company mission, vision, team, and journey timeline
- **Packages**: Detailed course packages with pricing and features
- **Testimonials**: Customer success stories and ratings
- **Contact**: Contact form with business information

### Authentication System
- **User Registration**: Account creation with email verification
- **Login/Logout**: Secure authentication system
- **Password Recovery**: Forgot password functionality
- **Role-based Access**: User and Admin roles

### User Dashboard
- **Dashboard Overview**: Course progress and statistics
- **My Courses**: Enrolled courses with progress tracking
- **Profile Management**: Update personal information and password
- **Order History**: View past purchases and payment details

### Admin Dashboard
- **Admin Overview**: System statistics and recent activity
- **Order Management**: View and update order statuses
- **User Management**: Manage registered users
- **Message Management**: Handle contact form submissions

### Additional Features
- **Course Detail Pages**: Detailed course information with curriculum
- **Secure Checkout**: Payment processing with multiple methods
- **Policy Pages**: Privacy Policy, Terms of Service, Refund Policy
- **Responsive Design**: Mobile-friendly interface
- **Modern UI**: Gradient-based design with smooth animations

## 🛠️ Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Design**: Custom CSS with gradient themes
- **Server**: Apache (XAMPP)

## 📁 Project Structure

```
UdyogWave/
├── assests/
│   ├── logo.png
│   └── logo-tranparent.png
├── config/
│   ├── config.php
│   └── database.php
├── database/
│   └── schema.sql
├── includes/
│   ├── header.php
│   └── footer.php
├── auth/
│   ├── login.php
│   ├── register.php
│   ├── forgot-password.php
│   └── logout.php
├── pages/
│   ├── about.php
│   ├── contact.php
│   ├── testimonials.php
│   ├── packages.php
│   ├── course-detail.php
│   ├── checkout.php
│   ├── privacy-policy.php
│   ├── terms-of-service.php
│   └── refund-policy.php
├── user/
│   ├── dashboard.php
│   ├── courses.php
│   ├── profile.php
│   └── orders.php
├── admin/
│   ├── dashboard.php
│   ├── orders.php
│   ├── users.php
│   └── messages.php
└── index.php
```

## 🚀 Installation

1. **Setup XAMPP**
   - Install XAMPP and start Apache and MySQL services
   - Place the project in `C:\xampp\htdocs\UdyogWave`

2. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `udyogwave`
   - Import the schema from `database/schema.sql`

3. **Configuration**
   - Update database credentials in `config/database.php` if needed
   - Default settings work with standard XAMPP installation

4. **Access the Website**
   - Visit: http://localhost/UdyogWave
   - Admin login: admin@udyogwave.com / admin123

## 🎨 Design System

### Colors
- **Primary Blue**: #3b82f6
- **Secondary Violet**: #8b5cf6  
- **Accent Coral**: #fb7185
- **Gradient**: Linear combination of all three colors

### Typography
- **Primary Font**: Inter (body text)
- **Secondary Font**: Poppins (headings)
- **Heading Scale**: H1(48px), H2(34px), H3(28px), H4(20px)

### Components
- **Cards**: White background, 12px radius, soft shadows
- **Buttons**: Gradient primary, outline secondary
- **Forms**: Clean inputs with focus states
- **Navigation**: Sticky navbar with scroll effects

## 📊 Database Schema

### Main Tables
- **users**: User accounts and profiles
- **courses**: Course/package information
- **orders**: Purchase transactions
- **enrollments**: User course enrollments
- **testimonials**: Customer testimonials
- **contact_messages**: Contact form submissions

## 🔐 Security Features

- Password hashing with PHP's password_hash()
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- Session-based authentication
- Role-based access control

## 📱 Responsive Design

- Mobile-first approach
- Flexible grid layouts
- Touch-friendly navigation
- Optimized for all screen sizes

## 🎯 Key Functionalities

### For Users
- Browse and purchase courses
- Track learning progress
- Manage profile and orders
- Access course materials
- Contact support

### For Admins
- Monitor platform statistics
- Manage user accounts
- Process orders and refunds
- Handle customer inquiries
- Update course content

## 🚀 Future Enhancements

- Payment gateway integration (Razorpay/Stripe)
- Email notifications system
- Course video streaming
- Mobile app development
- Advanced analytics dashboard
- Multi-language support

## 📞 Support

For technical support or questions:
- Email: support@udyogwave.com
- Phone: +91 98765 43210

## 📄 License

This project is proprietary software developed for UdyogWave.

---

**UdyogWave** - Empowering Entrepreneurs Since 2020 🚀
