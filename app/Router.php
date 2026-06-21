<?php

// Router.php

class Router
{
    private array $routes = [];

    public function getRoutes(): array
    {
        return $this->routes;
    }

    // On stocke juste la route et l'action
    public function addRoute(string $path, array $callback, string $method = "GET"): void
    {
        $method = strtoupper($method);
        $this->routes[$method][$path] = $callback;
    }

    public function get(string $path, array $callback): void
    {
        $this->addRoute($path, $callback, 'GET');
    }

    public function post(string $path, array $callback): void
    {
        $this->addRoute($path, $callback, 'POST');
    }

    public function run(): void
    {
        // On récupère la page dans l'URL, ex: index.php?url=about. Si rien, c'est l'accueil '/'
        $uri = $_GET['url'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // var_dump($uri); // Debug: Affiche l'URI demandée
        // var_dump($this->routes); // Debug: Affiche les routes disponibles
        // var_dump(isset($this->routes[$method][$uri])); // Debug: Vérifie si la route existe

        // Est-ce que la route existe dans notre tableau ?
        if (isset($this->routes[$method][$uri])) {
            $callback = $this->routes[$method][$uri];
            $controllerName = $callback[0];
            $action = $callback[1];

            // Sécurité : On vérifie si le fichier du contrôleur existe avant de le require
            $controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';
            // var_dump($controllerFile); // Debug: Affiche le chemin du fichier du contrôleur
            // var_dump(file_exists($controllerFile)); // Debug: Vérifie si le fichier du contrôleur existe
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                $controller = new $controllerName();
                $controller->$action();
                return;
            }
        }

        // --- GESTION DE LA 404 ---
        // Si rien ne correspond ou si le fichier contrôleur est introuvable
        $this->trigger404();
    }

    /**
     * Gère le rendu de la page d'erreur 404
     */
    private function trigger404(): void
    {
        http_response_code(404);

        // Chemin vers ton dossier de vues (à adapter selon ton architecture)
        // Par exemple si tes vues sont dans /app/views/errors/404.php
        $errorView = __DIR__ . '/app/views/404.php';

        if (file_exists($errorView)) {
            require_once $errorView;
        } else {
            // Affichage de secours minimaliste si la vue n'existe pas encore
            echo "<h1 style='text-align:center; margin-top:50px;'>404 - Page Introuvable</h1>";
        }

        exit(); // On stoppe le script proprement
    }
}
