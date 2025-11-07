# --- TAHAP 1: BUILD APLIKASI REACT ---
# Menggunakan Node 18-alpine sebagai image dasar yang ringan
FROM node:18-alpine AS builder

# Instal pnpm secara global
RUN npm install -g pnpm

WORKDIR /app

# Salin file dependensi
COPY package.json pnpm-lock.yaml ./
# Instal semua dependensi
RUN pnpm install

# Salin sisa kode aplikasi
COPY . .

# Jalankan build produksi (Vite akan membuat folder 'dist')
RUN pnpm run build

# --- TAHAP 2: SAJIKAN DENGAN NGINX ---
# Menggunakan image Nginx yang sangat ringan
FROM nginx:alpine

# Salin HANYA hasil build (folder 'dist') dari tahap 'builder'
# ke folder web server default Nginx
COPY --from=builder /app/dist /usr/share/nginx/html

# Ekspos port 80 (port default Nginx)
EXPOSE 80

# Perintah default untuk menjalankan Nginx
CMD ["nginx", "-g", "daemon off;"]