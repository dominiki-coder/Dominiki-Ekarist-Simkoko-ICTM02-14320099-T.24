DOMINIKI EKARIST SIMKOKO
   14320099/T.24
      ICTM_02
 # Student Grade Calculation System

A PHP-based student grade calculator with frontend UI, backend validation, and record persistence.

## Files
- `index.php` — main application page
- `css/style.css` — stylesheet for the UI
- `js/app.js` — frontend form and record rendering logic
- `api/calculate.php` — backend grade calculation endpoint and record saver
- `data/records.json` — persisted student grade records

## Run locally (XAMPP)
1. Start Apache in the XAMPP control panel.
2. Open your browser and visit:

```powershell
http://localhost/Grade/
```

## How to use
- Enter a student name and comma-separated scores.
- Submit the form to calculate average and letter grade.
- Results are saved and displayed in the records table.

## API example

```bash
curl -X POST -H "Content-Type: application/json" -d '{"name":"Jane Doe","scores":[78,90,85]}' http://localhost/Grade/api/calculate.php
```

## Notes
- The system stores results in `data/records.json`.
- You can refresh the browser to see saved records persist across sessions.
