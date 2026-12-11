<?php require_once __DIR__ . '/auth.php'; $pageTitle = $pageTitle ?? 'Equipment Management'; ?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?> | NVTI Baddegama</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
<link rel="icon" href="../images/favicon.png" type="image/png">
<style>
.equipment-footer {
    width:100%;
    margin-top: 40px;
    padding: 24px 20px;
    text-align: center;
    background: #0f2748;
    color: #ffffff;
}

.footer-system {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 12px;
}

.footer-developed {
    font-size: 12px;
    color: #cbd5e1;
    margin-bottom: 4px;
}

.footer-name {
    font-size: 14px;
    font-weight: 700;
}

.footer-name span {
    color: #10b981;
    margin: 0 5px;
}

.footer-center {
    font-size: 13px;
    margin-top: 4px;
    color: #cbd5e1;
}

.footer-copy {
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid rgba(255,255,255,.15);
    font-size: 11px;
    color: #94a3b8;
}
</style>
</head><body class="bg-slate-100 min-h-screen text-slate-800">
<nav class="bg-slate-900 text-white shadow"><div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
<a href="index.php" class="font-bold text-lg">NVTI Baddegama <span class="text-emerald-400">| Equipment</span></a>
<div class="flex flex-wrap gap-2 text-sm"><a href="index.php" class="px-3 py-2 rounded hover:bg-slate-700">Dashboard</a><a href="labs.php" class="px-3 py-2 rounded hover:bg-slate-700">Labs</a><a href="equipment_types.php" class="px-3 py-2 rounded hover:bg-slate-700">Types</a><a href="manage_equipment.php" class="px-3 py-2 rounded hover:bg-slate-700">Equipment</a><a href="maintenance.php" class="px-3 py-2 rounded hover:bg-slate-700">Maintenance</a><a href="../index.php" class="px-3 py-2 rounded bg-emerald-600 hover:bg-emerald-700">Main Admin</a></div>
</div></nav><main class="max-w-7xl mx-auto p-4 md:p-6">
<?php if(isset($_GET['msg'])): ?><div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 p-3"><?= htmlspecialchars($_GET['msg']) ?></div><?php endif; ?>
<?php if(isset($_GET['error'])): ?><div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 p-3"><?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
