<?php

// On inclut le routeur
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app/Router.php';

// On instancie le routeur
$router = new \Router();

// Liste de toutes les routes de l'application
$router->get("/",["HomeController","index"]);
$router->get("login",["UserController","Login"]);
$router->get("register",["UserController","Register"]);
$router->get("logout",["UserController","Logout"]);
$router->get("jeux",["",""]);
$router->get("equipes",["",""]);

$router->post("login",["UserController","PostLogin"]);
$router->post("register",["UserController","PostRegister"]);

require_once PATH_VUES. '/head.php';
require_once PATH_VUES. '/header.php';

// On utilise le routeur pour charger la route demandée
$router->run();

require_once PATH_VUES. '/footer.php';
