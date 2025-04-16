use BeyondCode\LaravelWebSockets\Facades\WebSocketsRouter;
use BeyondCode\LaravelWebSockets\WebSockets\Handlers\WebSocketHandler;

WebSocketsRouter::push('/app/{appKey}', WebSocketHandler::class);
