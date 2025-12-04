@echo off
echo =========================================
echo John's Gym Management System
echo Technical Report Generation
echo =========================================
echo.

echo This script will help you generate the PDF report.
echo.

echo Files created:
echo 1. Technical_Report_John_Gym_Management_System.md (Markdown version)
echo 2. Technical_Report_John_Gym_Management_System.html (HTML version)
echo.

echo To convert to PDF, you have several options:
echo.
echo Option 1 - Using Browser (Recommended):
echo 1. Open Technical_Report_John_Gym_Management_System.html in Chrome/Edge
echo 2. Press Ctrl+P (Print)
echo 3. Select "Save as PDF" as destination
echo 4. Choose appropriate settings and save
echo.

echo Option 2 - Using wkhtmltopdf (if installed):
echo wkhtmltopdf Technical_Report_John_Gym_Management_System.html Technical_Report.pdf
echo.

echo Option 3 - Using pandoc (if installed):
echo pandoc Technical_Report_John_Gym_Management_System.md -o Technical_Report.pdf
echo.

echo Option 4 - Online converters:
echo - Upload the HTML file to any HTML to PDF converter online
echo - Recommended: https://www.ilovepdf.com/html-to-pdf
echo.

echo =========================================
echo Report Contents:
echo =========================================
echo 1. System Overview
echo 2. System Architecture (MVC Pattern)
echo 3. Database Design (ERD + Tables)
echo 4. Authentication Module
echo 5. API Integration (GCash Payment)
echo 6. System Features/Modules
echo 7. Security Implementation
echo 8. Testing and Validation
echo 9. System Setup Guide
echo 10. Conclusion/Future Improvements
echo =========================================

pause

echo.
echo Opening HTML report in default browser...
start Technical_Report_John_Gym_Management_System.html

echo.
echo Script completed. The HTML file should now be open in your browser.
echo You can now print it as PDF using Ctrl+P -> Save as PDF.
echo.
pause