use App\Http\Controllers\WebhookController;

Route::match(['GET', 'POST'], '/webhook/whatsapp', [WebhookController::class, 'handle']);