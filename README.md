FTP username: hracbi
FTP pass :Preetham2u@9448439590
hracbi_db
username: hracbi
MySQL pass:Sudhir#555

# Human Rights & Anti-Corruption Bureau of India (HRACBI) Website

A complete professional website for the Human Rights & Anti-Corruption Bureau of India, built with HTML, CSS, JavaScript, PHP, and MySQL. This website is designed to be compatible with standard web hosting services and can be easily uploaded via FTP.

## 🌟 Features

### Core Functionality
- **Responsive Design**: Mobile-friendly interface that works on all devices
- **User Authentication**: Secure login/registration system with PHP sessions
- **Member Dashboard**: Comprehensive dashboard with profile management
- **Digital ID Cards**: Professional member ID cards with QR codes
- **Contact System**: Contact form with validation and email notifications
- **News & Updates**: Dynamic news section with admin management
- **Payment Integration**: Ready for payment gateway integration

### Member Features
- Profile management and updates
- Digital member ID card generation
- Event registration and management
- Resource access and downloads
- Payment history and renewals
- Activity tracking and notifications

### Security Features
- Password hashing with PHP's password_hash()
- CSRF protection
- Rate limiting for forms and login attempts
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- Session timeout management

## 📁 File Structure

```
hracbi-website/
├── index.html                 # Homepage
├── about.html                 # About Us page
├── news.html                  # News & Updates page
├── contact.html               # Contact Us page
├── login.html                 # Member Login page
├── register.html              # Member Registration page
├── dashboard.php              # Member Dashboard (PHP)
├── assets/
│   ├── css/
│   │   ├── style.css          # Main stylesheet
│   │   ├── responsive.css     # Responsive design
│   │   └── dashboard.css      # Dashboard specific styles
│   ├── js/
│   │   ├── main.js           # Main JavaScript functionality
│   │   ├── contact.js        # Contact form handling
│   │   ├── auth.js           # Authentication handling
│   │   ├── register.js       # Registration form handling
│   │   └── dashboard.js      # Dashboard functionality
│   └── images/
│       └── logo.png          # Organization logo (placeholder)
├── php/
│   ├── config.php            # Database configuration
│   ├── functions.php         # Common PHP functions
│   ├── login.php             # Login processing
│   ├── register.php          # Registration processing
│   ├── contact.php           # Contact form processing
│   ├── logout.php            # Logout handling
│   ├── update-profile.php    # Profile update handling
│   └── get-user-status.php   # User status API
├── database/
│   ├── schema.sql            # Database schema
│   └── sample_data.sql       # Sample data for testing
└── README.md                 # This file
```

## 🚀 Installation Instructions

### Prerequisites
- Web server with PHP 7.4+ support
- MySQL 5.7+ or MariaDB 10.2+
- Web hosting account with FTP access

### Step 1: Database Setup
1. Create a new MySQL database named `hracbi_db`
2. Import the database schema:
   ```sql
   mysql -u username -p hracbi_db < database/schema.sql
   ```
3. (Optional) Import sample data for testing:
   ```sql
   mysql -u username -p hracbi_db < database/sample_data.sql
   ```

### Step 2: Configuration
1. Edit `php/config.php` and update the database credentials:
   ```php
   define('DB_HOST', 'your_host');
   define('DB_NAME', 'hracbi_db');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

2. Update the site URL:
   ```php
   define('SITE_URL', 'https://hracbi.com');
   ```

3. Configure email settings for notifications:
   ```php
   define('SMTP_HOST', 'your_smtp_host');
   define('SMTP_USERNAME', 'your_email@domain.com');
   define('SMTP_PASSWORD', 'your_email_password');
   ```

### Step 3: File Upload
1. Upload all files to your web hosting account via FTP
2. Ensure the `uploads/` directory has write permissions (755 or 777)
3. Make sure PHP has write access to the session directory

### Step 4: Testing
1. Visit your website URL
2. Test user registration and login functionality
3. Try the contact form
4. Check the member dashboard

## 👤 Default Admin Account

After importing the database schema, you can log in with:
- **Email**: admin@hracbi.org
- **Password**: password

**Important**: Change the admin password immediately after first login!

## 🎨 Customization

### Logo and Branding
- Replace `assets/images/logo.png` with your organization's logo
- Update colors in `assets/css/style.css` by modifying the CSS variables:
  ```css
  :root {
      --primary-color: #1e40af;
      --secondary-color: #dc2626;
      --accent-color: #059669;
  }
  ```

### Content Updates
- Edit HTML files to update static content
- Modify `php/config.php` for organization details
- Update contact information in the footer

### Email Templates
- Customize email templates in `php/functions.php`
- Modify the `sendWelcomeEmail()` and other email functions

## 🔧 Configuration Options

### Membership Types and Fees
Edit the membership fees in `php/config.php`:
```php
define('MEMBERSHIP_FEES', [
    'individual' => 500,
    'student' => 250,
    'senior' => 300,
    'organization' => 2000
]);
```

### Security Settings
- Adjust session timeout in `php/config.php`
- Modify rate limiting settings
- Update password requirements

### File Upload Settings
- Change maximum file upload size
- Modify allowed file types
- Update upload directory path

## 📱 Mobile Responsiveness

The website is fully responsive and includes:
- Mobile-first design approach
- Hamburger menu for mobile navigation
- Touch-friendly buttons and forms
- Optimized images and content layout
- Responsive tables and cards

## 🔒 Security Features

### Authentication
- Secure password hashing
- Session management
- Remember me functionality
- Password reset capability

### Data Protection
- SQL injection prevention
- XSS protection
- CSRF token validation
- Input sanitization

### Rate Limiting
- Login attempt limiting
- Contact form rate limiting
- Registration rate limiting

## 📊 Database Schema

The database includes the following main tables:
- `users` - User accounts and profiles
- `contact_messages` - Contact form submissions
- `news` - News articles and updates
- `activity_logs` - User activity tracking
- `payments` - Payment records
- `events` - Event management
- `resources` - File resources

## 🎯 Features Overview

### For Members
- **Registration**: Multi-step registration process
- **Profile Management**: Update personal information
- **Digital ID Card**: Download and print member ID
- **Events**: Register for events and workshops
- **Resources**: Access to exclusive content
- **Payments**: Track membership payments

### For Administrators
- **User Management**: Approve/manage memberships
- **Content Management**: Add/edit news and resources
- **Event Management**: Create and manage events
- **Contact Management**: Handle contact inquiries
- **Analytics**: View site statistics and reports

## 🌐 Browser Compatibility

Tested and compatible with:
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

## 📞 Support

For technical support or questions about the website:
- Email: support@hracbi.org
- Phone: +91 98765 43210

## 📄 License

This website is developed specifically for the Human Rights & Anti-Corruption Bureau of India. All rights reserved.

## 🔄 Updates and Maintenance

### Regular Maintenance Tasks
1. **Database Cleanup**: Run the `CleanupOldData()` procedure regularly
2. **Security Updates**: Keep PHP and MySQL updated
3. **Backup**: Regular database and file backups
4. **Log Monitoring**: Check error logs and activity logs

### Adding New Features
1. Follow the existing code structure
2. Update database schema if needed
3. Add appropriate security measures
4. Test thoroughly before deployment

## 🚀 Deployment Checklist

Before going live:
- [ ] Update all configuration settings
- [ ] Change default admin password
- [ ] Test all forms and functionality
- [ ] Configure email settings
- [ ] Set up SSL certificate
- [ ] Configure backup system
- [ ] Test mobile responsiveness
- [ ] Verify security settings
- [ ] Set up monitoring and analytics

## 📈 Performance Optimization

The website includes several performance optimizations:
- Optimized CSS and JavaScript
- Efficient database queries with indexes
- Image optimization recommendations
- Caching headers for static assets
- Minified code for production

---

**Human Rights & Anti-Corruption Bureau of India**  
*Fighting for justice, transparency, and human rights across India since 2024*