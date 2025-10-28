<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $controller = new App\Http\Controllers\ProfileController();
    $request = Illuminate\Http\Request::create('/profile', 'GET');
    // Simulate authenticated user by setting the user resolver
    $user = App\Models\User::find(1);
    $request->setUserResolver(function () use ($user) { return $user; });

    $response = $controller->edit($request);

    // If view returned, attempt to render
    if ($response instanceof Illuminate\View\View) {
        echo "View name: " . $response->getName() . "\n";
        echo "Rendering view...\n";
        echo $response->render();
    } else {
        echo "Controller returned: " . get_class($response) . "\n";
    }
} catch (Throwable $e) {
    echo "Exception: " . get_class($e) . " - " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
