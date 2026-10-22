use App\Http\Controllers\RacikController;

// Endpoint publik untuk mengambil bahan baku racikan
Route::get('/bahan-racikan', [RacikController::class, 'getBahan']);

// Endpoint transaksi checkout (memotong stok)
Route::middleware('auth:sanctum')->post('/checkout-racikan', [RacikController::class, 'checkout']);