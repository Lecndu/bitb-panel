<?php

$router->get("/", ["AuthController", "login"]);
$router->get("/entrar", ["AuthController", "login"]);

$router->get("/dashboard", ["DashboardController", "index"]);
$router->get("/wordpress", ["WordpressController", "index"]);
$router->get("/wordpress/new", ["WordpressController", "create"]);
$router->get("/settings/database", ["DatabaseController", "index"]);

// Api routes
$router->post("/api/auth/login", ["AuthController", "login"], "api");
$router->get("/api/auth/logout", ["AuthController", "logout"], "api");
$router->post("/api/wordpress/install", ["WordpressController", "install"], "api");
