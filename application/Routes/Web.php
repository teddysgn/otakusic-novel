<?php
$routes->get('/permission', 'Frontend\HomeController::permission'); 
$routes->get('/errors', 'Frontend\HomeController::errors'); 
$routes->get('/coming', 'Frontend\HomeController::coming'); 
$routes->get('/contact', 'Frontend\HomeController::coming'); 
$routes->get('/about', 'Frontend\HomeController::about'); 
$routes->get('/otakufund', 'Frontend\HomeController::otakufund'); 
$routes->get('/auction', 'Frontend\HomeController::auction'); 
$routes->get('/dac-quyen-hoi-vien', 'Frontend\HomeController::member');
$routes->get('/vong-quay-may-man', 'Frontend\HomeController::wheel');
$routes->get('/hoi-dap', 'Frontend\HomeController::gpt');
$routes->post('/hoi-dap', 'Frontend\HomeController::gpt');

$routes->get('/logout/', 'Frontend\AuthController::logout');
$routes->get('/activation/(:any)/', 'Frontend\AuthController::activation:$1');
$routes->post('/activation/(:any)/', 'Frontend\AuthController::activation:$1');
$routes->get('/forgot-password/', 'Frontend\AuthController::forgotForm');
$routes->post('/send-forgot/', 'Frontend\AuthController::forgotSend');
$routes->get('login/', 'Frontend\AuthController::login', [\App\Middleware\NoAuthMiddleware::class]);
$routes->post('login', 'Frontend\AuthController::login', [\App\Middleware\NoAuthMiddleware::class]);
$routes->get('register/', 'Frontend\AuthController::register', [\App\Middleware\NoAuthMiddleware::class]);
$routes->post('register', 'Frontend\AuthController::register', [\App\Middleware\NoAuthMiddleware::class]);
$routes->get('user/profile', 'Frontend\UserController::profile', [\App\Middleware\AuthMiddleware::class]);


$routes->get('/admin', 'Backend\AdminController::index', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->get('/admin/dashboard/options/', 'Backend\DashboardController::options', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->get('/admin/dashboard/caching/(:any)/', 'Backend\DashboardController::caching:$1', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->get('/admin/(:any)/add/', 'Backend\$1Controller::add', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->post('/admin/(:any)/add/', 'Backend\$1Controller::add', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->post('/admin/(:any)/add_api/', 'Backend\$1Controller::add_api', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->post('/admin/(:any)/edit/(:any)', 'Backend\$1Controller::edit:$2', [\App\Middleware\AuthBackendMiddleware::class]); 
$routes->post('/admin/(:any)/edit_api/(:any)', 'Backend\$1Controller::edit_api:$2', [\App\Middleware\AuthBackendMiddleware::class]); 
$routes->get('/admin/(:any)/get/(:any)', 'Backend\$1Controller::get:$2', [\App\Middleware\AuthBackendMiddleware::class]);   
$routes->get('/admin/(:any)/delete/(:any)', 'Backend\$1Controller::delete:$2', [\App\Middleware\AuthBackendMiddleware::class]);   
$routes->get('/admin/(:any)/status/(:any)', 'Backend\$1Controller::status:$2', [\App\Middleware\AuthBackendMiddleware::class]);   
$routes->get('/admin/(:any)/finish/(:any)', 'Backend\$1Controller::finish:$2', [\App\Middleware\AuthBackendMiddleware::class]);   
$routes->get('/admin/(:any)/featured/(:any)', 'Backend\$1Controller::featured:$2', [\App\Middleware\AuthBackendMiddleware::class]);   
$routes->get('/admin/chapter/(:any)/paged/(:num)', 'Backend\ChapterController::paged:$1:$2', [\App\Middleware\AuthBackendMiddleware::class]); 
$routes->get('/admin/chapter/(:any)', 'Backend\ChapterController::index:$1', [\App\Middleware\AuthBackendMiddleware::class]); 
$routes->get('/admin/(:any)/paged/(:num)', 'Backend\$1Controller::paged:$2:$3', [\App\Middleware\AuthBackendMiddleware::class]); 
$routes->get('/admin/crawl/single', 'Backend\CrawlController::single', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->get('/admin/crawl/multiple', 'Backend\CrawlController::multiple', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->post('/admin/crawl/multiple', 'Backend\CrawlController::multiple', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->get('/admin/crawl/slug', 'Backend\CrawlController::slug', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->get('/admin/crawl/notification', 'Backend\CrawlController::notification', [\App\Middleware\AuthBackendMiddleware::class]);  
$routes->get('/admin/notification/novel', 'Backend\NotificationController::novel', [\App\Middleware\AuthBackendMiddleware::class]); 
$routes->get('/admin/notification/chapter', 'Backend\NotificationController::chapter', [\App\Middleware\AuthBackendMiddleware::class]); 
$routes->get('/admin/(:any)', 'Backend\$1Controller::index', [\App\Middleware\AuthBackendMiddleware::class]);   

$routes->get('/', 'Frontend\HomeController::index');  // Example: /
$routes->get('/home', 'Frontend\HomeController::home');  // Example: /
$routes->get('/chi-tiet/(:any)', 'Frontend\NovelController::detail:$1'); // Example: /movie/pham-nhan-tu-tien.html
$routes->get('/the-loai/(:any)/paged/(:num)', 'Frontend\NovelController::category:$1:$2'); // Example: /movie/cat/tien-hiep/
$routes->get('/tim-kiem/', 'Frontend\SearchController::index');  // Example: /search/paged/2
$routes->get('/tim-kiem/paged/(:num)', 'Frontend\SearchController::index:$1');  // Example: /search/paged/2
$routes->get('/the-loai/(:any)/', 'Frontend\NovelController::category:$1'); // Example: /movie/cat/tien-hiep/
$routes->get('/dich-gia/', 'Frontend\TranslatorController::index'); // Example: /movie/cat/tien-hiep/
$routes->get('/dich-gia/(:num)', 'Frontend\TranslatorController::info:$1'); // Example: /movie/cat/tien-hiep/
$routes->get('/doc-truyen/(:any)/chuong-(:any)', 'Frontend\NovelController::chapter:$1:$2'); // Example: /movie/pham-nhan-tu-tien/tap-1
$routes->get('/group/', 'Frontend\GroupController::index'); // Example: /movie/pham-nhan-tu-tien/tap-1
$routes->get('/group/info', 'Frontend\GroupController::info'); // Example: /movie/pham-nhan-tu-tien/tap-1
$routes->get('/(:any)/', 'Frontend\NovelController::index');  // Example: /movie/



