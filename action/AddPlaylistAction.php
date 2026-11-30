<?php

namespace iutnc\deefy\action;

use iutnc\deefy\config\ConnectionFactory;

class AddPlaylistAction extends Action
{
    public function execute(): string
    {
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nomPlaylist'] ?? '');

            if ($nom === '') {
                $erreur = 'Le nom de la playlist est obligatoire.';
            } else {
                $pdo = ConnectionFactory::getConnection();
                $requete = $pdo->prepare('INSERT INTO playlist (nom) VALUES (?)');
                $requete->execute([$nom]);
                $_SESSION['playlist_courante'] = (int) $pdo->lastInsertId();

                header('Location: ?action=current');
                exit;
            }
        }

        return '<h1>Créer une playlist vide</h1>'
            . ($erreur !== '' ? '<p class="error">' . $this->h($erreur) . '</p>' : '')
            . '<form method="post" action="?action=add-playlist">'
            . '<label for="nomPlaylist">Nom de la playlist</label>'
            . '<input id="nomPlaylist" type="text" name="nomPlaylist" maxlength="150" required>'
            . '<button type="submit">Créer la playlist</button>'
            . '</form>';
    }
}
