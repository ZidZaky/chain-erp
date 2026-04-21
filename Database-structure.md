# Chain-ERP Database Structure

**Deskripsi:** Dokumen ini berisi rancangan lengkap struktur database untuk aplikasi Chain-ERP, mencakup modul Authentication, Produksi, Inventory, Purchasing, Quality Control, Logistik Internal, dan Penjualan (Outbound).

---

## 1. MODULE: AUTHENTICATION & RBAC
**Fungsi:** Manajemen User dan Hak Akses.
**Penanggung Jawab:** Zidan

### `users`
- **id** (`BIGINT`, PK): ID unik user.
- **role_id** (`FK` -> `roles`): Role yang dimiliki user.
- **username** (`VARCHAR`): Username login.
- **email** (`VARCHAR`): Email user.
- **password** (`VARCHAR`): Hash password.
- **full_name** (`VARCHAR`): Nama lengkap.
- **status** (`ENUM`): `'active'`, `'inactive'`, `'banned'`.
- **created_at** (`DATETIME`).
- **updated_at** (`DATETIME`).

### `roles`
- **id** (`INT`, PK).
- **name** (`VARCHAR`): Nama role (e.g., Admin, Staff Gudang).
- **guard_name** (`VARCHAR`): Default 'web'.

### `role_has_permissions`
- Pivot table (Role -> Permission).

---

## 2. MODULE: MASTER DATA PRODUCT & BOM
**Fungsi:** Manajemen Barang dan Resep Produksi.
**Penanggung Jawab:** Dika (Product) & Zidan (Bill of Materials)

### `products`
- **id** (`BIGINT`, PK).
- **sku** (`VARCHAR`, UNIQUE): Kode unik barang.
- **name** (`VARCHAR`): Nama barang.
- **type** (`ENUM`): `'raw_material'`, `'semi_finished'`, `'finished_good'`.
- **uom** (`VARCHAR`): Unit of Measure (Pcs, Kg, Ltr).
- **minimum_stock_level** (`INT`).
- **description** (`TEXT`).

### `bom_headers`
- **id** (`BIGINT`, PK).
- **product_id** (`FK` -> `products`): Produk jadi yang akan dibuat.
- **name** (`VARCHAR`): Nama resep.
- **qty_output** (`DECIMAL`): Jumlah output per batch resep.
- **is_active** (`BOOLEAN`).

### `bom_materials`
- **id** (`BIGINT`, PK).
- **bom_header_id** (`FK` -> `bom_headers`).
- **material_id** (`FK` -> `products`): Bahan baku yang dibutuhkan.
- **quantity** (`DECIMAL`): Jumlah bahan per qty_output header.
- **unit** (`VARCHAR`).

---

## 3. MODULE: WAREHOUSE, LOCATION (QR), & INVENTORY
**Fungsi:** Manajemen Stok Fisik dan Lokasi.
**Penanggung Jawab:** Dika

### `warehouses`
- **id** (`INT`, PK).
- **name** (`VARCHAR`).
- **address** (`TEXT`).
- **latitude** (`DECIMAL`): GIS Coordinate.
- **longitude** (`DECIMAL`): GIS Coordinate.

### `storage_locations`
- **id** (`BIGINT`, PK).
- **warehouse_id** (`FK` -> `warehouses`).
- **code** (`VARCHAR`): Kode lokasi terbaca manusia.
- **qr_code_string** (`VARCHAR`): String unik untuk scan QR.
- **type** (`ENUM`): `'receiving'`, `'racking'`, `'quarantine'`, `'shipping'`.

### `inventory_stocks`
- **id** (`BIGINT`, PK).
- **product_id** (`FK` -> `products`).
- **storage_location_id** (`FK` -> `storage_locations`).
- **quantity** (`DECIMAL`): Stok on-hand.
- **batch_number** (`VARCHAR`, NULLABLE).

---

## 4. MODULE: SUPPLIER & PURCHASING
**Fungsi:** Pembelian Bahan Baku External.
**Penanggung Jawab:** Zidan

### `suppliers`
- **id** (`BIGINT`, PK).
- **name** (`VARCHAR`).
- **contact_person** (`VARCHAR`).
- **phone** (`VARCHAR`).
- **email** (`VARCHAR`).
- **address** (`TEXT`).

### `purchase_orders`
- **id** (`BIGINT`, PK).
- **po_number** (`VARCHAR`, UNIQUE).
- **supplier_id** (`FK` -> `suppliers`).
- **user_id** (`FK` -> `users`): Pembuat PO.
- **status** (`ENUM`): `'draft'`, `'submitted'`, `'approved'`, `'received'`, `'cancelled'`.
- **order_date** (`DATETIME`).
- **expected_delivery_date** (`DATE`).

### `purchase_order_items`
- **id** (`BIGINT`, PK).
- **purchase_order_id** (`FK` -> `purchase_orders`).
- **product_id** (`FK` -> `products`).
- **quantity_ordered** (`DECIMAL`).
- **quantity_received** (`DECIMAL`).
- **price_per_unit** (`DECIMAL`).

---

## 5. MODULE: QUALITY CHECKING (QC)
**Fungsi:** Pengecekan Kualitas (Incoming & Production).
**Penanggung Jawab:** Dika

### `inbound_deliveries`
- **id** (`BIGINT`, PK).
- **purchase_order_id** (`FK` -> `purchase_orders`).
- **delivery_note_number** (`VARCHAR`): No. Surat Jalan Supplier.
- **received_date** (`DATETIME`).

### `qc_inspections`
*Tabel ini bersifat fleksibel (Polymorphic) untuk menangani Incoming & Production QC.*
- **id** (`BIGINT`, PK).
- **type** (`ENUM`): `'incoming_material'`, `'production_result'`.
- **inbound_delivery_id** (`FK` -> `inbound_deliveries`, NULLABLE): Diisi jika Incoming QC.
- **production_order_id** (`FK` -> `production_orders`, NULLABLE): Diisi jika Production QC.
- **product_id** (`FK` -> `products`).
- **inspector_id** (`FK` -> `users`).
- **qty_check** (`DECIMAL`): Total diperiksa.
- **qty_passed** (`DECIMAL`): Total bagus.
- **qty_rejected** (`DECIMAL`): Total rusak.
- **rejection_reason** (`TEXT`).
- **status** (`ENUM`): `'pending'`, `'completed'`.

---

## 6. MODULE: PRODUCTION & GIS (Core Logic)
**Fungsi:** Eksekusi Produksi dan Rute Antar Gudang.
**Penanggung Jawab:** Zidan

### `production_orders`
- **id** (`BIGINT`, PK).
- **order_number** (`VARCHAR`).
- **product_id** (`FK` -> `products`).
- **qty_planned** (`DECIMAL`).
- **qty_actual** (`DECIMAL`).
- **start_date** (`DATETIME`).
- **end_date** (`DATETIME`).
- **status** (`ENUM`): `'draft'`, `'approved'`, `'in_progress'`, `'completed'`, `'cancelled'`.
- **warehouse_id** (`FK` -> `warehouses`).

### `production_material_usage`
- **id** (`BIGINT`, PK).
- **production_order_id** (`FK` -> `production_orders`).
- **material_id** (`FK` -> `products`).
- **qty_used** (`DECIMAL`): Realisasi pemakaian bahan.

### `warehouse_routes` (GIS)
- **id** (`BIGINT`, PK).
- **origin_warehouse_id** (`FK` -> `warehouses`).
- **destination_warehouse_id** (`FK` -> `warehouses`).
- **distance_km** (`DECIMAL`).
- **estimated_time_minutes** (`INT`).
- **route_geometry** (`TEXT/JSON`): Polyline peta.
- **is_optimized** (`BOOLEAN`).

---

## 7. MODULE: OUTBOUND TRANSACTIONS (SIMPLIFIED)
**Fungsi:** Mencatat barang keluar (Penjualan/Pemakaian) dan langsung mengurangi stok.
**Penanggung Jawab:** Zidan

### `outbound_transactions`
- **id** (`BIGINT`, PK).
- **trx_number** (`VARCHAR`, UNIQUE): Kode Transaksi (e.g., OUT-001).
- **customer_name** (`VARCHAR`): Nama pembeli (Free text, karena sekali beli).
- **warehouse_id** (`FK` -> `warehouses`): Stok dikurangi dari gudang mana.
- **user_id** (`FK` -> `users`): Siapa yang mengeluarkan barang.
- **transaction_date** (`DATETIME`): Waktu barang keluar.
- **notes** (`TEXT`).

### `outbound_items`
- **id** (`BIGINT`, PK).
- **outbound_transaction_id** (`FK` -> `outbound_transactions`).
- **product_id** (`FK` -> `products`).
- **quantity** (`INT`): Jumlah barang keluar.

---

## 8. ALUR IMPLEMENTASI DATABASE (REVISED FLOW)

1. **SALES ORDER (TRIGGER BARANG KELUAR)**
   - Customer memesan barang -> Input `sales_orders`.
   - Sistem cek ketersediaan stok di `inventory_stocks`.
   - **Jika stok ada:** Langsung ke langkah 7 (Outbound).
   - **Jika stok kurang:** Trigger ke langkah 2 (Produksi).

2. **PRODUCTION ORDER CREATED**
   - User/Sistem membuat row di `production_orders`.

3. **CEK BOM & KEBUTUHAN MATERIAL**
   - Sistem hitung kebutuhan via `bom_materials`.
   - Cek stok material.

4. **PURCHASING (Jika material kurang)**
   - Buat `purchase_orders` -> Barang datang -> `inbound_deliveries` -> **QC Incoming**.

5. **PRODUKSI & QC FINISHED GOODS**
   - Produksi berjalan -> Selesai -> **QC Production**.
   - Stok Finished Goods bertambah.

6. **PENYELESAIAN PRODUKSI**
   - Stok material berkurang, stok produk jadi bertambah.

7. **OUTBOUND (Barang Keluar)**
   - Membuat `outbound_deliveries` berdasarkan Sales Order.
   - **Stok Finished Goods dikurangi** dari `inventory_stocks`.
   - (Menjawab pertanyaan: Produk keluar saat fase ini).