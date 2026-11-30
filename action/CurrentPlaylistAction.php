<?php

namespace iutnc\deefy\action;

class CurrentPlaylistAction extends Action
{
    public function execute(): string
    {
        if (!isset($_SESSION['playlist_courante'])) {
            return '<h1>Playlist courante</h1><p>Aucune playlist n’est sélectionnée. <a href="?action=playlists">Choisir une playlist</a>.</p>';
        }

        // DisplayPlaylistAction lit l'identifiant enregistré dans la session.
        return (new DisplayPlaylistAction())->execute();
    }
}
