<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/database.php';

use App\Models\CatModel;
use App\Controllers\CatController;

$db = getConnection();
$catModel = new CatModel($db);
$catController = new CatController($catModel);

$router = new \Bramus\Router\Router();
$router->setBasePath('/sia-lab7');

// Route Grouping for /cats
$router->mount('/cats', function() use ($router, $catController) {
    $router->get('/', [$catController, 'index']);          // GET /cats
    $router->get('/(\d+)', [$catController, 'show']);      // GET /cats/{id}
    $router->post('/', [$catController, 'store']);         // POST /cats
    $router->put('/(\d+)', [$catController, 'update']);    // PUT /cats/{id}
    $router->delete('/(\d+)', [$catController, 'destroy']); // DELETE /cats/{id}
});

$router->run();