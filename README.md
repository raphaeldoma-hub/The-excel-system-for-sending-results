# Mzumbe Secondary School Results Sender
// 14326078/t.24 - RAPHAEL DOMA NTEMINYANDA

A PHP application for Mzumbe Secondary School that lets the Academic Master upload a CSV file of student results, parse each row, and generate secure WhatsApp notification links for parents.

## Features

✓ CSV file upload for student results
✓ Automatic WhatsApp link generation
✓ Parent phone number processing
✓ Multi-subject grade tracking
✓ MySQL database integration
✓ Responsive web interface
✓ Sample data seeding utilities

## Project Structure

### **public/** - Web Application
- `index.php` — Upload form interface
- `process.php` — CSV processing engine
- `css/style.css` — Application styling
- `uploads/` — Temporary CSV storage

### **database/** - Database Files
- `DB.SQL` — Complete database schema
- `seed_database.php` — Sample data population
- `check_db.php` — Connection verification
- `SETUP.md` — Database setup guide

### **docs/** - Documentation
- `README.md` — This file
- `GETTING_STARTED.md` — Quick start guide
- Test and utility scripts

## Installation

### 1. Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB 5.7 or higher
- Apache/Nginx web server

### 2. Setup Steps

**a) Place in Web Root**
```bash
# Copy to XAMPP
copy results-sender C:\xampp\htdocs\

# Or to your web server directory
cp -r results-sender /var/www/html/
```

**b) Setup Database**
- Open phpMyAdmin
- Select "Import"
- Choose `database/DB.SQL`
- Click Import

**c) Verify Connection**
```bash
php database/check_db.php
```

**d) Seed Sample Data (Optional)**
```bash
php database/seed_database.php
```

### 3. Access Application
Open browser: `http://localhost/results-sender/public/index.php`

## CSV Format

Your CSV file must have a header row with these columns:

| Column | Required | Description |
|--------|----------|-------------|
| `child_name` or `student_name` | Yes | Student name |
| `student_class` or `class` | Yes | Class (e.g., "Form 1A") |
| `term` | Yes | Academic term |
| `subject` | Yes | Subject name |
| `grade` | Yes | Grade/mark |
| `parent_phone` | Yes | Phone in digits only |
| `parent_name` | No | Parent's name |
| `message` or `result` | No | Custom message |

### Example CSV
```csv
child_name,student_cSlass,term,subject,grade,parent_phone,parent_name
ELIZA,Form 1A,Term 1,Mathematics,A,255712345678,ELIZA
Mary Smith,Form 1A,Term 1,English,B,255787654321,EMMANUEL
```

## WhatsApp Integration

The system generates `wa.me` links that:
- Use parent phone numbers
- Include personalized messages
- Open WhatsApp Web or mobile app
- Include student name, class, subject, and grade

### Example Link
```
https://wa.me/255712345678?text=Hi%20DEUS,%20HELENA%20Doe%20scored%20A%20in%20Mathematics
```

## Database Schema

### Tables
- `forms` — Academic levels (Form 1-6)
- `streams` — Class sections (A, B, C, D)
- `school_classes` — Combined Form+Stream
- `students` — Student records
- `parents` — Parent contact info
- `student_parent` — Student-parent relationships
- `subjects` — Subject list
- `results` — Grade records
- `notifications` — WhatsApp message logs

## Utility Scripts

### Database Management
```bash
# Check connection
php database/check_db.php

# Seed sample data
php database/seed_database.php

# Reset all data
php database/truncate_and_reset.php

# Update academic year
php database/update_year_to_2026.php
```

## Configuration

Edit database connection in:
- `database/check_db.php`
- `database/seed_database.php`
- Application files (if using DB queries)

Change these variables:
```php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'mzumbe_results_sender';
```

## Troubleshooting

### Issue: Database Connection Failed
- Verify MySQL is running
- Check credentials (user, password)
- Ensure `mzumbe_results_sender` database exists
- Run `database/check_db.php` to verify

### Issue: CSV Upload Error
- Ensure file is `.csv` format
- Check header row matches expected columns
- Verify phone numbers are digits only
- Look for duplicate column names

### Issue: WhatsApp Links Not Working
- Verify phone numbers include country code (e.g., 255 for Tanzania)
- Check message length (WhatsApp has limits)
- Test link in browser first

## Support

For issues or questions:
1. Check `GETTING_STARTED.md` for quick help
2. Review database setup in `database/SETUP.md`
3. Verify all files are in correct folders
4. Check PHP error logs

## License

School use only - Mzumbe Secondary School

## Version

1.0.0 - 2026 Academic Year
