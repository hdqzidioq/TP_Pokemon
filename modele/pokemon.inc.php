<?php

    function getAllPokemons() {
        $json = file_get_contents(__DIR__ . '/../data/pokemons.json');
        return json_decode($json, true);
    }

    function showOnePokemonById($id) {

    }
?>