# Database Setup Guide

## Installation Steps

1. **Import Schema**
   - Open phpMyAdmin or MySQL CLI
   - Import `DB.SQL` into your MySQL/MariaDB server
   - This creates the `mzumbe_results_sender` database and all required tables

2. **Seed Sample Data** (Optional)
   - Run `seed_database.php` to populate sample data
   - Command: `php seed_database.php`

3. **Verify Database Connection**
   - Run `check_db.php` to verify connection
   - Command: `php check_db.php`

## Database Structure

- **forms** - Academic form levels (e.g., Form 1, Form 2)
- **streams** - Class streams (e.g., A, B, C)
- **school_classes** - Combined form+stream classes
- **students** - Student information
- **parents** - Parent contact information
- **student_parent** - Links students to parents
- **subjects** - Subject list
- **results** - Individual result records
- **notifications** - WhatsApp message logs

## Utility Scripts

- `seed_database.php` - Populate sample data
- `check_db.php` - Test database connection
- `truncate_and_reset.php` - Clear all data (reset)
- `update_year_to_2026.php` - Update academic year

## Files Included

- `DB.SQL` - Database schema
- `seed_database.php` - Sample data seeding
- `check_db.php` - Connection verification
- `truncate_and_reset.php` - Data reset utility
- `update_year_to_2026.php` - Year update utility
