STEP 9 QR FIX – DIRECT ROUTE

The previous /baddegama/?itemno=... route produced HTTP 500 on the hosting server.
This version intentionally removes the rewrite dependency and uses a direct public file.

UPLOAD:
  qr.php                    -> public_html/baddegama/qr.php
  generate_qr.php           -> replace existing public_html/baddegama/generate_qr.php
  download_all_qr.php       -> replace/rename existing bulk QR generator as needed

DO NOT upload the previous .htaccess from Step 9.
DO NOT replace the existing baddegama/index.php.

TEST:
  https://nvtibaddegama.site/baddegama/qr.php?itemno=NVTI-BDG-SD-AC-01

Expected:
  NVTI Baddegama Equipment Asset Identification page.

Once this direct URL works, generate/print QR codes. All new QR URLs use:
  /baddegama/qr.php?itemno=ASSET-ID
