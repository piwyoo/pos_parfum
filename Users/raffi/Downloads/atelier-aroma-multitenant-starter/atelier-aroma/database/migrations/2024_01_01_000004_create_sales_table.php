public function up(): void
{
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_number')->unique();
        $table->decimal('total_price', 12, 2);
        $table->decimal('cash', 12, 2);
        $table->decimal('change', 12, 2);
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
        $table->timestamps();
    });
}