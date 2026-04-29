<?php
// LAPISAN KEAMANAN 1: Hanya izinkan method POST (Gagal jika diakses lewat browser biasa)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Method Not Allowed');
}

// LAPISAN KEAMANAN 2: Cek token rahasia dari Header, BUKAN dari URL
$headers = getallheaders();
$token = isset($headers['X-Deploy-Token']) ? $headers['X-Deploy-Token'] : '';

// Ganti 'KunciRahasiaFuboru2026' dengan password yang rumit
if ($token !== 'KunciRahasiaFuboru2026') {
    http_response_code(403);
    die('Forbidden - Token Salah atau Hilang');
}

echo "Memulai proses deployment SECURE WEBHOOK...\n";
echo "=================================================\n\n";

// 1. Git Pull
echo "[1/4] Menarik kode terbaru...\n";
echo shell_exec('cd /home/chainerp/chain-erp && git pull origin main 2>&1');

// 2. Migrate Fresh & Seed
echo "\n[2/4] Reset Database & Seeding...\n";
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan migrate:fresh --seed --force 2>&1');

// 3. Clear Cache
echo "\n[3/4] Membersihkan Cache...\n";
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan optimize:clear 2>&1');

// 4. Build Cache Baru
echo "\n[4/4] Membangun Cache Baru...\n";
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan config:cache 2>&1');
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan route:cache 2>&1');

echo "\n=================================================\n";
echo "Deployment Selesai!\n";
