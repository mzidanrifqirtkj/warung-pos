<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE product_variants ADD CONSTRAINT fk_variants_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE');
        DB::statement('ALTER TABLE products ADD CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL');
        DB::statement('ALTER TABLE stock_movements ADD CONSTRAINT fk_stock_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE');
        DB::statement('ALTER TABLE stock_movements ADD CONSTRAINT fk_stock_warehouse FOREIGN KEY (warehouse_id) REFERENCES warehouses(id) ON DELETE SET NULL');
        DB::statement('ALTER TABLE sale_items ADD CONSTRAINT fk_sale_items_sale FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE');
        DB::statement('ALTER TABLE sale_items ADD CONSTRAINT fk_sale_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT');
        DB::statement('ALTER TABLE purchase_order_items ADD CONSTRAINT fk_po_items_po FOREIGN KEY (purchase_order_id) REFERENCES purchase_orders(id) ON DELETE CASCADE');
        DB::statement('ALTER TABLE purchase_order_items ADD CONSTRAINT fk_po_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT');
        DB::statement('ALTER TABLE purchase_orders ADD CONSTRAINT fk_po_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE RESTRICT');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE products DROP CONSTRAINT IF EXISTS fk_products_category');
        DB::statement('ALTER TABLE product_variants DROP CONSTRAINT IF EXISTS fk_variants_product');
        DB::statement('ALTER TABLE stock_movements DROP CONSTRAINT IF EXISTS fk_stock_product');
        DB::statement('ALTER TABLE stock_movements DROP CONSTRAINT IF EXISTS fk_stock_warehouse');
        DB::statement('ALTER TABLE sale_items DROP CONSTRAINT IF EXISTS fk_sale_items_sale');
        DB::statement('ALTER TABLE sale_items DROP CONSTRAINT IF EXISTS fk_sale_items_product');
        DB::statement('ALTER TABLE purchase_order_items DROP CONSTRAINT IF EXISTS fk_po_items_po');
        DB::statement('ALTER TABLE purchase_order_items DROP CONSTRAINT IF EXISTS fk_po_items_product');
        DB::statement('ALTER TABLE purchase_orders DROP CONSTRAINT IF EXISTS fk_po_supplier');
    }
};
