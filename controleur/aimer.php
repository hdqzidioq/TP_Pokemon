<?php

if ($_SERVER["SCRIPT_FILENAME"] == __FILE__) {
    $racine = "..";
}
include_once "$racine/modele/bd.aimer.inc.php";
include_once "$racine/modele/bd.utilisateur.inc.php";

if (isset($_GET["id"])) {
    $idP = $_GET["id"];
}

$username = getUserLoggedOn();

$user_id = getIdByUsername($username);

if ($user_id["id"] != "") {
    $aimer = getAimerById($user_id["id"], $idP);

    if ($aimer == false) {
        addAimer($user_id["id"], $idP);
    } else {
        delAimer($user_id["id"], $idP);
    }
}

header('Location: ' . $_SERVER['HTTP_REFERER']);
?>