<?php

namespace iutnc\deefy\action;

class DefaultAction extends Action
{
    public function execute(): string
    {
        return '<section class="hero">
            <h1>Bienvenue sur Deefy</h1>
            <p>Retrouve tes playlists, crée-en de nouvelles et ajoute tes pistes.</p>
            <p><a class="button" href="?action=playlists">Voir mes playlists</a></p>
        </section>';
    }
}
