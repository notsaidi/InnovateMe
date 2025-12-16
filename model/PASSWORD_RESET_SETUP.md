# Password Reset Setup Instructions

## 1. Database Setup

Run the following SQL query in your database to create the password_reset_tokens table:

```sql
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `token` (`token`),
  KEY `email` (`email`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Note:** The table will be created automatically when you first use the forgot password feature, but it's recommended to create it manually first.

## 2. Gmail SMTP Configuration

### Option A: Using Gmail App Password (Recommended)

#### Step 1: Enable 2-Step Verification
1. Go to your Google Account: https://myaccount.google.com/
2. Click on **Security** in the left sidebar
3. Under "Signing in to Google", find **2-Step Verification** and click on it
4. Follow the steps to enable 2-Step Verification (you'll need your phone)

#### Step 2: Find App Passwords
**IMPORTANT:** App Passwords only appear AFTER you enable 2-Step Verification!

If you can't find "App passwords" in Security settings, try these methods:

**Method 1: Direct Link**
- Go directly to: https://myaccount.google.com/apppasswords
- You may need to sign in again

**Method 2: Search in Google Account**
1. Go to https://myaccount.google.com/
2. Click the **Search** icon (magnifying glass) at the top
3. Type "App passwords" and click on it

**Method 3: Through Security Settings**
1. Go to https://myaccount.google.com/security
2. Scroll down to find "2-Step Verification"
3. Click on "2-Step Verification" (not just the toggle)
4. Scroll down on that page - you should see "App passwords" link
5. Click "App passwords"

#### Step 3: Generate App Password
1. Once you're on the App passwords page:
   - Select **Mail** as the app
   - Select **Other (Custom name)** as the device
   - Enter a name like "User Management System"
   - Click **Generate**
2. Copy the 16-character password (it will look like: `abcd efgh ijkl mnop`)
3. **Remove all spaces** when using it in config.php

**If you still can't find App Passwords:**
- Make sure 2-Step Verification is FULLY enabled (not just started)
- Try using a different browser
- Make sure you're using a personal Gmail account (not a Google Workspace account - those work differently)
- Wait a few minutes after enabling 2-Step Verification for the option to appear

### Option B: Alternative Email Services (If App Password Doesn't Work)

If you can't get App Passwords to work, you can use other email services:

#### Using Outlook/Hotmail:
```php
define('SMTP_HOST', 'smtp-mail.outlook.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_USERNAME', 'your-email@outlook.com');
define('SMTP_PASSWORD', 'your-outlook-password');
```

#### Using Yahoo Mail:
```php
define('SMTP_HOST', 'smtp.mail.yahoo.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_USERNAME', 'your-email@yahoo.com');
define('SMTP_PASSWORD', 'your-yahoo-app-password'); // Yahoo also requires app password
```

#### Using Local Mail Server (XAMPP):
If you're testing locally, you can use XAMPP's built-in mail server or configure sendmail:
```php
// For local testing, you might not need SMTP
// The mail() function will work if sendmail is configured
```

### Step 4: Update Configuration
1. Open `config.php` in the root directory
2. Find the email configuration section (at the bottom)
3. Update these values:
   - `SMTP_USERNAME`: Your Gmail address (e.g., `yourname@gmail.com`)
   - `SMTP_PASSWORD`: The 16-character App Password you just generated (remove spaces)
   - `FROM_EMAIL`: Usually the same as SMTP_USERNAME
   - `APP_URL`: Your website URL (e.g., `http://localhost/mvc_project2` or your domain)

**Example for Gmail:**
```php
define('SMTP_USERNAME', 'yourname@gmail.com');
define('SMTP_PASSWORD', 'abcdefghijklmnop'); // Your 16-character App Password (no spaces)
define('FROM_EMAIL', 'yourname@gmail.com');
define('APP_URL', 'http://localhost/mvc_project2');
```

**Example for Outlook:**
```php
define('SMTP_HOST', 'smtp-mail.outlook.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_USERNAME', 'yourname@outlook.com');
define('SMTP_PASSWORD', 'your-outlook-password');
define('FROM_EMAIL', 'yourname@outlook.com');
define('APP_URL', 'http://localhost/mvc_project2');
```

## 3. PHPMailer (Optional but Recommended)

For better email delivery, you can install PHPMailer using Composer:

```bash
composer require phpmailer/phpmailer
```

If you don't have Composer or PHPMailer, the system will fall back to PHP's built-in `mail()` function, which may not work well with Gmail SMTP.

## 4. Testing Your Email Configuration

### Quick Test Script
We've created a test script to help you verify your email setup:

1. Open in browser: `http://localhost/mvc_project2/models/test_email.php`
2. Enter your email address
3. Click "Send Test Email"
4. Check your inbox for the test email

This will help you verify that your SMTP settings are correct before testing the full password reset flow.

### Full Password Reset Test
1. Go to the login page
2. Click "Forgot Password?"
3. Enter a registered email address
4. Check the email inbox (and spam folder) for the reset link
5. Click the link to reset your password

## Troubleshooting

### Email not sending?
- Verify your Gmail App Password is correct (no spaces)
- Check that 2-Step Verification is enabled
- Make sure `APP_URL` in config.php matches your actual domain
- Check PHP error logs for detailed error messages

### Token expired or invalid?
- Reset tokens expire after 1 hour
- Each token can only be used once
- Request a new password reset if the token expires

### PHPMailer errors?
- Make sure PHPMailer is installed via Composer
- Check that all SMTP settings in config.php are correct
- Verify your Gmail App Password is valid

