<?php

namespace iutnc\deefy\action;

use iutnc\deefy\config\ConnectionFactory;

class AddPodcastTrackAction extends Action
{
    public function execute(): string
    {
        $idPlaylist = $_SESSION['playlist_courante'] ?? null;
        if ($idPlaylist === null) {
            return '<h1>Ajouter une piste</h1><p>Choisis d’abord une playlist. <a href="?action=playlists">Voir mes playlists</a>.</p>';
        }

        $pdo = ConnectionFactory::getConnection();
        $verification = $pdo->prepare('SELECT id, nom FROM playlist WHERE id = ?');
        $verification->execute([$idPlaylist]);
        $playlist = $verification->fetch();

        if (!$playlist) {
            unset($_SESSION['playlist_courante']);
            return '<h1>Playlist introuvable</h1><p><a href="?action=playlists">Retour aux playlists</a>.</p>';
        }

        $erreur = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $artiste = trim($_POST['artiste'] ?? '');
            $duree = trim($_POST['duree'] ?? '');

            if ($titre === '') {
                $erreur = 'Le titre est obligatoire.';
            } elseif ($duree !== '' && !preg_match('/^\d{1,3}:\d{2}$/', $duree)) {
                $erreur = 'La durée doit être au format minutes:secondes (ex. 3:45).';
            } else {
                $requete = $pdo->prepare('INSERT INTO track (playlist_id, titre, artiste, duree) VALUES (?, ?, ?, ?)');
                $requete->execute([$idPlaylist, $titre, $artiste, $duree === '' ? null : $duree]);
                header('Location: ?action=current');
                exit;
            }
        }

        return '<h1>Ajouter une piste</h1>'
            . '<p>Playlist : <strong>' . $this->h($playlist['nom']) . '</strong></p>'
            . ($erreur !== '' ? '<p class="error">' . $this->h($erreur) . '</p>' : '')
            . '<form method="post" action="?action=add-track">'
            . '<label for="titre">Titre *</label><input id="titre" type="text" name="titre" maxlength="200" required>'
            . '<label for="artiste">Artiste</label><input id="artiste" type="text" name="artiste" maxlength="150">'
            . '<label for="duree">Durée (minutes:secondes)</label><input id="duree" type="text" name="duree" placeholder="3:45" pattern="[0-9]{1,3}:[0-9]{2}">'
            . '<button type="submit">Ajouter la piste</button>'
            . '</form>';
    }
}
