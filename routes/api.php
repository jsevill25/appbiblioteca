
// --- API para guardar progreso de lectura (Requiere autenticación con Sanctum/Session) ---
use App\Http\Controllers\ReadingHistoryController;

Route::middleware('auth:sanctum')->post('/history/update', [ReadingHistoryController::class, 'updateHistory']);
