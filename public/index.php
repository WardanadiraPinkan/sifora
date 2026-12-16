<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../app/Core/App.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Model.php';
require_once __DIR__ . '/../app/Core/Controller.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Helpers/AuthHelper.php';
require_once __DIR__ . '/../app/Helpers/FlashHelper.php';
require_once __DIR__ . '/../app/Helpers/CSRFHelper.php';
require_once __DIR__ . '/../app/Helpers/ValidationHelper.php';
require_once __DIR__ . '/../app/Helpers/UploadHelper.php';
require_once __DIR__ . '/../app/Helpers/FormatHelper.php';
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/Middleware/RoleMiddleware.php';

\Core\Router::handle();
