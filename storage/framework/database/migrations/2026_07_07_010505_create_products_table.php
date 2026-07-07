public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('sku')->unique();
        $table->decimal('selling_price');
        $table->decimal('cost_price');
        $table->integer('stock')->default(0);
        $table->integer('min_stock')->default(0);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
public function down() { Schema::dropIfExists('products'); }