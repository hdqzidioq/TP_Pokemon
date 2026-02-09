<?php
    if ($_SERVER["SCRIPT_FILENAME"] == __FILE__) {
        $racine = "..";
    }
    
    include_once "$racine/modele/pokemon.inc.php";

    if (isset($_GET["id"])) {
        $id = $_GET["id"];
    }

    $pokemon = showOnePokemonById($id);

    $titre = "Detail de Pokemon";
    include "$racine/vue/entete.html.php";
    include "$racine/vue/vuePokemonDetail.php";
    include "$racine/vue/pied.html.php";
?>