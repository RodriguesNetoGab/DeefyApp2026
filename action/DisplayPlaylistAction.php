<?php

namespace iutnc\deefy\action;

use iutnc\deefy\config\ConnectionFactory;

class DisplayPlaylistAction extends Action
{
    public function execute(): string
    {
        $pdo = ConnectionFactory::getConnection();

        // Quand on clique sur une playlist, son identifiant devient celui de la session.
        if (isset($_GET['id']) && ctype_digit((string) $_GET['id'])) {
            $_SESSION['playlist_courante'] = (int) $_GET['id'];
        }

        $id = $_SESSION['playlist_courante'] ?? null;
        if ($id === null) {
            return '<h1>Playlist</h1><p>Aucune playlist sélectionnée. <a href="?action=playlists">Choisir une playlist</a>.</p>';
        }

        $requete = $pdo->prepare('SELECT id, nom FROM playlist WHERE id = ?');
        $requete->execute([$id]);
        $playlist = $requete->fetch();

        if (!$playlist) {
            unset($_SESSION['playlist_courante']);
            return '<h1>Playlist introuvable</h1><p><a href="?action=playlists">Retour aux playlists</a>.</p>';
        }

        $requete = $pdo->prepare('SELECT id, titre, artiste, duree FROM track WHERE playlist_id = ? ORDER BY id');
        $requete->execute([$id]);
        $tracks = $requete->fetchAll();

        $html = '<h1>' . $this->h($playlist['nom']) . '</h1>';
        $html .= '<p class="muted">Cette playlist est maintenant la playlist courante.</p>';
        $html .= '<p><a class="button" href="?action=add-track">Ajouter une piste</a></p>';

        if (count($tracks) === 0) {
            $html .= '<p>Cette playlist ne contient aucune piste.</p>';
        } else {
            $html .= '<ol class="track-list">';
            foreach ($tracks as $track) {
                $html .= '<li><strong>' . $this->h($track['titre']) . '</strong>';
                if ($track['artiste'] !== '') {
                    $html .= ' — ' . $this->h($track['artiste']);
                }
                if ($track['duree'] !== null && $track['duree'] !== '') {
                    $html .= ' <span class="muted">(' . $this->h((string) $track['duree']) . ')</span>';
                }
                $html .= '</li>';
            }
            $html .= '</ol>';
        }

        return $html;
    }
}
