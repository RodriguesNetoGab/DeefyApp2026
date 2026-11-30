<?php

namespace iutnc\deefy\action;

use iutnc\deefy\config\ConnectionFactory;

class ListPlaylistsAction extends Action
{
    public function execute(): string
    {
        $pdo = ConnectionFactory::getConnection();
        $requete = $pdo->query('SELECT id, nom FROM playlist ORDER BY nom');
        $playlists = $requete->fetchAll();

        $html = '<h1>Mes playlists</h1>';
        $html .= '<p><a class="button" href="?action=add-playlist">Créer une playlist</a></p>';

        if (count($playlists) === 0) {
            $html .= '<p>Aucune playlist pour le moment.</p>';
        } else {
            $html .= '<ul class="playlist-list">';
            foreach ($playlists as $playlist) {
                $id = (int) $playlist['id'];
                $nom = $this->h($playlist['nom']);
                $html .= '<li><a href="?action=playlist&amp;id=' . $id . '">' . $nom . '</a></li>';
            }
            $html .= '</ul>';
        }

        return $html;
    }
}
