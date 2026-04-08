<?php
// Token rahasia agar tidak ada orang asing yang iseng mengeksekusi file ini
$token = $_GET['token'] ?? '';
if ($token !== 'SuperRahasiaERP2026') {
    die('Akses Ditolak!');
}

echo "<pre>Memulai proses deployment...\n\n";

// 1. Pindah ke folder repo dan lakukan git pull
echo "1. Menarik kode terbaru dari GitHub:\n";
echo shell_exec('cd /home/chainerp/chain-erp && git pull origin main 2>&1');

// 2. Eksekusi Artisan Migrate & Cache
echo "\n2. Mengupdate Database & Cache:\n";
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan migrate --force 2>&1');
echo shell_exec('cd /home/chainerp/chain-erp/chain-erp-webapp && /opt/alt/php82/usr/bin/php artisan config:cache 2>&1');

echo "\nDeployment Selesai!</pre>";
