<?php

namespace iutnc\deefy\dispatch;

class Dispatcher
{
    private string $action;
    private array $routes = [];

    public function __construct()
    {
        $this->action = $_GET['action'] ?? 'default';
    }

    public function addRoute(string $action, string $class): self
    {
        $this->routes[$action] = $class;
        return $this;
    }

    public function run(): void
    {
        if (!isset($this->routes[$this->action])) {
            http_response_code(404);
            $html = '<h1>Action inconnue</h1><p>La page demandée n’existe pas.</p>';
        } else {
            $class = $this->routes[$this->action];
            $objetAction = new $class();
            $html = $objetAction->execute();
        }

        $this->renderPage($html);
    }

    private function renderPage(string $html): void
    {
        echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deefy</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="?action=default">Deefy</a>
    <nav>
        <a href="?action=playlists">Mes playlists</a>
        <a href="?action=add-playlist">Créer une playlist</a>
        <a href="?action=current">Playlist courante</a>
    </nav>
</header>
<main class="container">' . $html . '</main>
<footer>Mini-projet Développement Web S3</footer>
</body>
</html>';
    }
}
