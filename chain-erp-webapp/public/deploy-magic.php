<?php
// Token rahasia
$token = $_GET['token'] ?? '';
if ($token !== 'SuperRahasiaERP2026') {
    // Berikan HTTP Status 403 agar GitHub tahu ini gagal
    http_response_code(403);
    die('Akses Ditolak! Token Salah.');
}

echo "Memulai proses deployment FULL...\n";
echo "=================================================\n\n";

// 1. Pindah ke folder repo dan lakukan git pull
echo "[1/4] Menarik kode terbaru dari GitHub...\n";
echo shell_exec('cd /home/chainerp/chain-erp && git pull origin main 2>&1');

// 2. Eksekusi Artisan Migrate Fresh & Seed (--force wajib di server production)
echo "\n[2/4] Reset Database & Seeding (migrate:fresh --seed)...\n";
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan migrate:fresh --seed --force 2>&1');

// 3. Clear Semua Cache Lama
echo "\n[3/4] Membersihkan Cache Lama...\n";
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan optimize:clear 2>&1');

// 4. Buat Cache Baru (Config, Route, View) agar web ngebut
echo "\n[4/4] Membangun Cache Baru...\n";
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan config:cache 2>&1');
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan route:cache 2>&1');
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan view:cache 2>&1');

echo "\n=================================================\n";
echo "Deployment Selesai dan Sukses!\n";
