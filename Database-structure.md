# Chain-ERP Database Structure

**Deskripsi:** Dokumen ini berisi rancangan lengkap struktur database untuk aplikasi Chain-ERP, mencakup modul Authentication, Produksi, Inventory, Purchasing, Quality Control, dan Logistik.

---

## 1. MODULE: AUTHENTICATION & RBAC
**Fungsi:** Manajemen User dan Hak Akses.
**Penanggung Jawab:** Zidan

### `users`
- **id** (`BIGINT`, PK): ID unik user.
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

### `permissions`
- **id** (`INT`, PK).
- **name** (`VARCHAR`): Nama permission (e.g., create_po).

### `model_has_roles`
- Pivot table (User -> Role).

### `role_has_permissions`
- Pivot table (Role -> Permission).

---

## 2. MODULE: MASTER DATA PRODUCT & BOM
**Fungsi:** Manajemen Barang dan Resep Produksi.
**Penanggung Jawab:** Dika (Product) & Zidan (BOM)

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

## 7. ALUR IMPLEMENTASI DATABASE (FLOW)

1. **PRODUCTION ORDER CREATED**
   - User membuat row baru di `production_orders` (status: `draft`).
   - Input: `product_id`, `qty_planned`.

2. **CEK BOM & KEBUTUHAN MATERIAL**
   - Sistem query ke `bom_materials` berdasarkan `product_id`.
   - Hitung kebutuhan = `(qty_planned / qty_output) * material_qty`.
   - Sistem cek `inventory_stocks` untuk ketersediaan.

3. **APPROVAL MANAGEMENT**
   - Jika stok cukup → Manager approve → status: `approved`.
   - Jika stok kurang → Sistem meminta pembuatan PO → status pending/draft.

4. **PURCHASING (Jika stok kurang)**
   - User membuat `purchase_orders`.
   - Barang tiba → `inbound_deliveries` → **QC Incoming** (`qc_inspections` type: `incoming_material`).
   - Jika lolos QC → stok material bertambah → produksi bisa dilanjutkan.

5. **PRODUKSI & QC FINISHED GOODS**
   - Produksi berjalan (`in_progress`).
   - Produksi selesai → **QC Production** (`qc_inspections` type: `production_result`).
   - User input hasil bagus vs rusak.

6. **PENYELESAIAN (COMPLETION)**
   - Saat status `completed`:
     - Sistem **mengurangi** stok material (`inventory_stocks`) sesuai `qty_used`.
     - Sistem **menambah** stok barang jadi (`inventory_stocks`) sesuai hasil QC `qty_passed`.