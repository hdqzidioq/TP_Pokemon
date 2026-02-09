<?php

    function getAllPokemons() {
        $json = file_get_contents(__DIR__ . '/../data/pokemons.json');
        return json_decode($json, true);
    }

    function showOnePokemonById($id) {
        $pokemons = getAllPokemons();

        foreach ($pokemons as $pokemon) {
            if (isset($pokemon['pokedex_id']) && $pokemon['pokedex_id'] == $id) {
                return $pokemon;
            }
        }
        return null;
    }
?>