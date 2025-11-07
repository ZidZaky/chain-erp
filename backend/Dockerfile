# --- TAHAP 1: BUILD APLIKASI ---
# Menggunakan Node 18-alpine sebagai image dasar yang ringan
FROM node:18-alpine AS builder

# Instal pnpm secara global di dalam kontainer
RUN npm install -g pnpm

# Tentukan direktori kerja di dalam kontainer
WORKDIR /app

# Salin file dependensi terlebih dahulu untuk caching
COPY package.json pnpm-lock.yaml ./
# Instal SEMUA dependensi (termasuk devDependencies) untuk build
RUN pnpm install

# Salin sisa kode aplikasi
COPY . .

# Jalankan build produksi
RUN pnpm run build

# --- TAHAP 2: BUAT IMAGE PRODUKSI AKHIR ---
# Mulai dari image dasar yang bersih lagi
FROM node:18-alpine

# Instal pnpm lagi
RUN npm install -g pnpm
WORKDIR /app

# Salin file dependensi lagi
COPY package.json pnpm-lock.yaml ./
# Instal HANYA dependensi produksi (lebih sedikit)
RUN pnpm install --prod

# Salin folder 'dist' (hasil build) dari tahap 'builder'
COPY --from=builder /app/dist ./dist
# Salin folder 'prisma' (penting untuk migrasi) dari tahap 'builder'
COPY --from=builder /app/prisma ./prisma

# Jalankan migrasi database
# 'migrate deploy' adalah perintah yang aman untuk produksi
RUN pnpm exec prisma migrate deploy

# Ekspos port yang digunakan oleh NestJS
EXPOSE 3000

# Perintah default untuk menjalankan aplikasi
CMD [ "node", "dist/main" ]