
public function up(): void
{
    Schema::create('sale_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
        $table->string('product_name');
        $table->string('type'); // 'Single' atau 'Racikan Custom'
        $table->integer('bottle_size');
        $table->string('ratio');
        $table->integer('quantity');
        $table->decimal('price', 12, 2);
        $table->decimal('subtotal', 12, 2);
        $table->timestamps();
    });
}