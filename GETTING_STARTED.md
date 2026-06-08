# Getting Started with Results Sender

## Quick Start

1. **Place Project in Web Root**
   - Copy entire `results-sender` folder to `htdocs/` or your PHP server root
   - Example: `C:\xampp\htdocs\results-sender`

2. **Setup Database**
   - Navigate to `database/` folder
   - Follow instructions in `SETUP.md`
   - Import `DB.SQL` using phpMyAdmin or MySQL CLI

3. **Access Application**
   - Open browser: `http://localhost/results-sender/public/index.php`
   - Upload a CSV file with student results

4. **Generate WhatsApp Links**
   - Results are processed and displayed
   - Click WhatsApp links to send messages to parents

## Project Structure

```
results-sender/
├── public/           # Web application files
│   ├── index.php     # Main upload form
│   ├── process.php   # CSV processing
│   ├── css/          # Stylesheets
│   └── uploads/      # Temporary CSV storage
│
├── database/         # Database utilities
│   ├── DB.SQL        # Schema
│   └── seed_database.php
│
└── docs/            # Documentation & utilities
    ├── README.md
    └── Test scripts
```

## CSV Format Requirements

Your CSV must have these columns:
- `child_name` or `student_name`
- `student_class` or `class`
- `term`
- `subject`
- `grade`
- `parent_phone` (digits only, international format)
- `parent_name` (optional)
- `message` or `result` (optional custom message)

## Support Files

- Testing utilities in `docs/` folder
- Validation scripts for HTML/database
- Sample output files

## Next Steps

1. Review `README.md` in docs folder for complete documentation
2. Configure database connection in application files
3. Test with sample CSV data
4. Deploy to production
