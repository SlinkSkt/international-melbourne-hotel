# International Melbourne Hotel - Web Application
URL ACCESS: https://jupiter.csit.rmit.edu.au/~s3894630/Zhen%20Xiao%20s3894630-3
A PHP-based web application for managing hotel facilities, bookings, and user interactions. This project was completed in 2023 by Zhen Xiao (s3894630).

## Table of Contents

- [Features](#features)
- [Technologies Used](#technologies-used)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Security Notes](#security-notes)
- [License](#license)
- [Author](#author)

## Features

- **User Authentication**: Secure login and registration system
- **Facility Management**: Add, edit, delete, and view hotel facilities
- **Interactive Gallery**: Browse facilities with filtering by bed configuration
- **User Galleries**: Personalized facility galleries for logged-in users
- **Image Upload**: Upload and manage facility images
- **Responsive Design**: Modern, mobile-friendly interface using Bootstrap 5
- **Dynamic Carousel**: Homepage carousel showcasing latest facilities

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: 
  - Bootstrap 5.3.2
  - Custom CSS
  - JavaScript (ES6+)
- **Web Server**: Apache/Nginx

## Prerequisites

Before you begin, ensure you have the following installed:

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache or Nginx)
- Git (for cloning the repository)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd "Zhen Xiao s3894630-3"
   ```

2. **Set up the database configuration**
   ```bash
   # Copy the example configuration files
   cp db_connect.inc.example db_connect.inc
   cp inc/db_connect.inc.example inc/db_connect.inc
   ```

3. **Configure database credentials**
   - Edit `db_connect.inc` and `inc/db_connect.inc`
   - Update the database connection settings with your credentials

4. **Import the database schema**
   ```bash
   mysql -u your_username -p your_database < hotel.sql
   ```
   Or use phpMyAdmin to import `hotel.sql`

5. **Set proper permissions**
   ```bash
   chmod 755 images/
   chmod 644 images/*
   ```

## Configuration

### Database Configuration

Edit `db_connect.inc` and `inc/db_connect.inc` with your database credentials:

```php
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "your_database";
```

### File Upload Settings

- Maximum image size: 1MB
- Supported format: JPEG only
- Upload directory: `images/`

## Database Setup

The database consists of two main tables:

1. **users**: Stores user account information
   - userID (Primary Key)
   - username
   - password (SHA-1 hashed)
   - reg_date

2. **facilities**: Stores hotel facility information
   - facilityid (Primary Key)
   - facilityname
   - description
   - image
   - caption
   - capacity
   - price
   - configuration
   - username

## Usage

### For Visitors

1. Browse facilities on the **Facilities** page
2. View detailed information by clicking on any facility
3. Filter facilities by bed configuration in the **Gallery**
4. Register an account to add your own facilities

### For Registered Users

1. **Login** with your credentials
2. **Add Facilities**: Navigate to "Add A Facility" in the navigation menu
3. **Edit Facilities**: Click "Edit" on any facility detail page
4. **Delete Facilities**: Click "Delete" on any facility detail page
5. **View Your Gallery**: Access your personalized gallery from the footer

## Project Structure

```
.
├── inc/                    # Include files
│   ├── db_connect.inc      # Database connection (not in repo)
│   ├── db_connect.inc.example
│   ├── header.inc          # HTML header
│   ├── footer.inc          # HTML footer
│   ├── nav.inc             # Navigation bar
│   └── hotel.sql           # Database schema
├── images/                 # Uploaded images
├── index.php              # Homepage
├── facilities.php         # Facilities listing
├── details.php            # Facility details
├── gallery.php            # Gallery with filtering
├── add.php                # Add facility form
├── facilities_edit.php    # Edit facility form
├── facilities_delete.php  # Delete facility confirmation
├── login.php              # Login page
├── register.php           # Registration page
├── process_login.php      # Login handler
├── process_register.php   # Registration handler
├── process_add.php        # Add facility handler
├── logout.php             # Logout handler
├── user.php               # User gallery
├── styles.css             # Custom styles
├── main.js                # JavaScript functionality
├── .gitignore             # Git ignore rules
├── LICENSE                # MIT License
└── README.md              # This file
```

## Security Notes

 **Important Security Considerations:**

1. **Never commit `db_connect.inc`** files with real credentials
2. Always use the `.example` template files for configuration
3. The current implementation uses SHA-1 for password hashing (consider upgrading to `password_hash()`)
4. Ensure proper file permissions on the server
5. Validate and sanitize all user inputs
6. Use prepared statements (already implemented in most queries)

##  License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

##  Author

**Zhen Xiao (s3894630)**

- Project completed in 2023
- RMIT University

---

**Note**: This project was developed as part of academic coursework. For production use, please implement additional security measures and follow best practices.
