<?php
    if ($_SERVER["SCRIPT_FILENAME"] == __FILE__) {
        $racine = "..";
    }
    include_once "$racine/modele/pokemon.inc.php";

    $pokemons = getAllPokemons();

    $titre = "Liste des Pokemons";
    include "$racine/vue/entete.html.php";
    include "$racine/vue/vuePokemonList.php";
    include "$racine/vue/pied.html.php";
?>