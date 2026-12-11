# Step 4 – QR Generation / Scan + Equipment Admin UI

Final QR path:

`https://nvtibaddegama.site/baddegama/qr.php?itemno=ASSET-ID`

Admin equipment list now supports:
- Search by keyword
- Course / Lab / Equipment Type filters
- Course + Lab columns
- Quantity
- View
- Admin-only Edit
- Maintenance
- QR preview
- Download QR PNG
- Print QR
- Select equipment and download bulk QR ZIP
- CSV export

Instructor/Senior Instructor permissions remain controlled by `include/auth.php` and assigned courses.

Do not replace `public_html/include/connection.php`.
