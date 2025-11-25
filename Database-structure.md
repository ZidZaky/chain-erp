# Chain-ERP Database Structure
# Dokumen berisi rancangan struktur database untuk aplikasi Chain-ERP:
# Authentication, Produksi, Inventory, Purchasing, dan Logistik.

==============================================================
1. MODULE: AUTHENTICATION & RBAC (Manajemen User)
Penanggung Jawab: Zidan
==============================================================

TABLE: users
- id (BIGINT, PK)
- username (VARCHAR)
- email (VARCHAR)
- password (VARCHAR)
- full_name (VARCHAR)
- status (ENUM: active, inactive, banned)
- created_at (DATETIME)
- updated_at (DATETIME)

TABLE: roles
- id (INT, PK)
- name (VARCHAR)
- guard_name (VARCHAR)

TABLE: permissions
- id (INT, PK)
- name (VARCHAR)

TABLE: model_has_roles  (Pivot User -> Role)
TABLE: role_has_permissions (Pivot Role -> Permission)

==============================================================
2. MODULE: MASTER DATA PRODUCT & BOM
Penanggung Jawab:
- Product: Dika
- BOM: Zidan
==============================================================

TABLE: products
- id (BIGINT, PK)
- sku (VARCHAR, UNIQUE)
- name (VARCHAR)
- type (ENUM: raw_material, semi_finished, finished_good)
- uom (VARCHAR)
- minimum_stock_level (INT)
- description (TEXT)

TABLE: bom_headers
- id (BIGINT, PK)
- product_id (FK -> products)
- name (VARCHAR)
- qty_output (DECIMAL)
- is_active (BOOLEAN)

TABLE: bom_materials
- id (BIGINT, PK)
- bom_header_id (FK -> bom_headers)
- material_id (FK -> products)
- quantity (DECIMAL)
- unit (VARCHAR)

==============================================================
3. MODULE: WAREHOUSE, LOCATION (QR), & INVENTORY
Penanggung Jawab: Dika
==============================================================

TABLE: warehouses
- id (INT, PK)
- name (VARCHAR)
- address (TEXT)
- latitude (DECIMAL)
- longitude (DECIMAL)

TABLE: storage_locations
- id (BIGINT, PK)
- warehouse_id (FK -> warehouses)
- code (VARCHAR)
- qr_code_string (VARCHAR)
- type (ENUM: receiving, racking, quarantine, shipping)

TABLE: inventory_stocks
- id (BIGINT, PK)
- product_id (FK -> products)
- storage_location_id (FK -> storage_locations)
- quantity (DECIMAL)
- batch_number (VARCHAR, NULLABLE)

==============================================================
4. MODULE: SUPPLIER & PURCHASING
Penanggung Jawab: Zidan
==============================================================

TABLE: suppliers
- id (BIGINT, PK)
- name (VARCHAR)
- contact_person (VARCHAR)
- phone (VARCHAR)
- email (VARCHAR)
- address (TEXT)

TABLE: purchase_orders
- id (BIGINT, PK)
- po_number (VARCHAR, UNIQUE)
- supplier_id (FK -> suppliers)
- user_id (FK -> users)
- status (ENUM: draft, submitted, approved, received, cancelled)
- order_date (DATETIME)
- expected_delivery_date (DATE)

TABLE: purchase_order_items
- id (BIGINT, PK)
- purchase_order_id (FK -> purchase_orders)
- product_id (FK -> products)
- quantity_ordered (DECIMAL)
- quantity_received (DECIMAL)
- price_per_unit (DECIMAL)

==============================================================
5. MODULE: QUALITY CHECKING (QC)
Penanggung Jawab: Dika
==============================================================

TABLE: inbound_deliveries
- id (BIGINT, PK)
- purchase_order_id (FK -> purchase_orders)
- delivery_note_number (VARCHAR)
- received_date (DATETIME)

TABLE: qc_inspections
- id (BIGINT, PK)
- inbound_delivery_id (FK -> inbound_deliveries)
- product_id (FK -> products)
- qty_received (DECIMAL)
- qty_passed (DECIMAL)
- qty_rejected (DECIMAL)
- inspector_id (FK -> users)
- notes (TEXT)
- status (ENUM: pending, completed)

==============================================================
6. MODULE: PRODUCTION & GIS (Core Logic)
Penanggung Jawab: Zidan
==============================================================

TABLE: production_orders
- id (BIGINT, PK)
- order_number (VARCHAR)
- product_id (FK -> products)
- qty_planned (DECIMAL)
- qty_actual (DECIMAL)
- start_date (DATETIME)
- end_date (DATETIME)
- status (ENUM: draft, approved, in_progress, completed, cancelled)
- warehouse_id (FK -> warehouses)

TABLE: production_material_usage
- id (BIGINT, PK)
- production_order_id (FK -> production_orders)
- material_id (FK -> products)
- qty_used (DECIMAL)

TABLE: warehouse_routes (GIS Routing / Sweep Algorithm)
- id (BIGINT, PK)
- origin_warehouse_id (FK -> warehouses)
- destination_warehouse_id (FK -> warehouses)
- distance_km (DECIMAL)
- estimated_time_minutes (INT)
- route_geometry (TEXT/JSON)
- is_optimized (BOOLEAN)

==============================================================
7. ALUR IMPLEMENTASI DATABASE (FLOW)
==============================================================

1. PRODUCTION ORDER CREATED
   - User membuat row baru di production_orders (status: draft).
   - Input: product_id, qty_planned.

2. CEK BOM & KEBUTUHAN MATERIAL
   - Sistem query ke bom_materials berdasarkan product_id.
   - Hitung kebutuhan = (qty_planned / qty_output) * material_qty.
   - Sistem cek inventory_stocks untuk ketersediaan.

3. APPROVAL MANAGEMENT
   - Jika stok cukup → Manager approve → status: approved.
   - Jika stok kurang → Sistem minta PO → tidak bisa approve dulu.

4. PURCHASING (Jika stok kurang)
   - User membuat purchase_orders.
   - Saat barang tiba → inbound_deliveries → qc_inspections.
   - Jika lolos QC → stok bertambah → produksi bisa dilanjutkan.

5. PRODUKSI SELESAI
   - Saat status = completed:
     • Sistem mengurangi stok material (inventory_stocks).
     • Sistem menambah stok finished goods.
     • Pencatatan actual usage → production_material_usage.
