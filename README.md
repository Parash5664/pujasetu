# PujaSetu - Nepali Puja Booking Platform

A static, mobile-friendly website for booking puja services across Nepal.

## Project Structure

```
pujasetu/
├── index.html
├── services.html
├── about.html
├── contact.html
├── faq.html
├── terms.html
├── css/
│   └── main.css
├── js/
│   ├── main.js
│   └── booking.js
├── php/
│   └── booking.php
├── admin/
│   ├── index.html
│   ├── bookings.php
│   ├── .htaccess
│   └── .htpasswd
├── bookings/
│   └── bookings.csv
├── assets/
│   └── images/
└── README.md
```

## Setup Instructions

### Local Development

1. Clone or download this repository
2. Place the entire folder in your web server's document root:
   - For Apache: `/var/www/html/pujasetu`
   - For Nginx: `/usr/share/nginx/html/pujasetu`
3. Start your web server (Apache/Nginx) or use PHP's built-in server:
   ```bash
   cd pujasetu
   php -S localhost:8000
   ```
4. Visit `http://localhost:8000` in your browser

### Server Requirements

- PHP 7.0 or higher
- Apache or Nginx web server
- Write permissions for the `bookings/` directory

## Features

- Responsive design (mobile-first)
- Service listing with detailed puja pages
- Booking form with validation
- CSV-based booking storage
- Email notifications
- Accessible forms with client-side validation

## Configuration

### Admin Email

Change the admin email in `php/booking.php`:
```php
$admin_email = "admin@pujasetu.example";
```

### SMTP Configuration

To switch from PHP mail() to SMTP, replace the mail sending code with PHPMailer:

1. Download PHPMailer: https://github.com/PHPMailer/PHPMailer
2. Include it in your project
3. Replace the mail() function with:
```php
// SMTP configuration example
$mail = new PHPMailer\PHPMailer\PHPMailer();
$mail->isSMTP();
$mail->Host = 'smtp.example.com';
$mail->SMTPAuth = true;
$mail->Username = 'your@email.com';
$mail->Password = 'yourpassword';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('admin@pujasetu.example', 'PujaSetu');
$mail->addAddress($admin_email);
$mail->isHTML(true);
$mail->Subject = 'New Puja Booking';
$mail->Body = $email_body;
$mail->send();
```

## Testing

### Booking Form Validation

1. Try submitting the form without required fields
2. Check that validation errors display correctly
3. Submit a valid form and verify:
   - Data is appended to `bookings/bookings.csv`
   - Email is sent to admin (check server mail logs)
   - Confirmation page displays correctly

### CSV Write Test

1. Check that `bookings/bookings.csv` is created after first booking
2. Verify CSV format matches:
   `id,timestamp,service,date,time,name,phone,email,address,notes`

### Email Sending Test

1. Configure a local mail server or use a testing service
2. Submit a booking and verify email delivery
3. Check spam/junk folders if email doesn't arrive

## Security Features

- Honeypot field for spam protection
- Server-side validation of all inputs
- Rate limiting (commented implementation)
- Sanitization of user inputs

## Admin Dashboard (Optional)

The admin dashboard allows you to view all bookings in a table format.

### Setup Instructions

1. The admin page is located in the `admin/` directory
2. It's protected with basic HTTP authentication
3. To set up authentication:
   - Generate a proper `.htpasswd` file with your desired username and password
   - Update the `AuthUserFile` path in `admin/.htaccess` to point to your `.htpasswd` file
   - Example to generate .htpasswd: `htpasswd -c /path/to/.htpasswd username`
4. The admin page can be accessed at `http://yoursite.com/admin/`

### Default Credentials

For testing purposes, the default credentials are:
- Username: `admin`
- Password: `password`

**Important:** Change these credentials in production!

## Localization

To add Nepali language support:
1. Create a `lang/` directory
2. Add `lang/en.json` and `lang/np.json` files
3. Modify JavaScript to load appropriate language file
4. Update HTML templates to use language variables

## Customization

### Colors

The site uses a warm color palette:
- Primary: Saffron (#FF9933)
- Secondary: Deep Maroon (#800000)
- Accent: Cream (#FFFDD0)
- Text: Dark Gray (#333333)

### Fonts

Uses Roboto with Nepali script fallback:
```css
font-family: 'Roboto', 'Noto Sans Devanagari', sans-serif;
```

## Content Sources

All puja descriptions are sourced from the PujaSetu collection document.
Each puja detail page includes a footnote: "Content sourced from PujaSetu collection."

## License

This project is open source and available under the MIT License.