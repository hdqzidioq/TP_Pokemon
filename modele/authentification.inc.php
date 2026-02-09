<?php

include_once "bd.utilisateur.inc.php";

function login($username, $password) {
    if (!isset($_SESSION)) {
        session_start();
    }

    $util = getUtilisateurByUsername($username);
    $mdpBD = $util["password"];

    if (trim($mdpBD) == trim(crypt($password, $mdpBD))) {
        // le mot de passe est celui de l'utilisateur dans la base de donnees
        $_SESSION["username"] = $username;
        $_SESSION["password"] = $mdpBD;
    }
}

function logout() {
    if (!isset($_SESSION)) {
        session_start();
    }
    unset($_SESSION["username"]);
    unset($_SESSION["password"]);
}

function getUserLoggedOn(){
    if (isLoggedOn()){
        $ret = $_SESSION["username"];
    }
    else {
        $ret = "";
    }
    return $ret;
        
}

function isLoggedOn() {
    if (!isset($_SESSION)) {
        session_start();
    }
    $ret = false;

    if (isset($_SESSION["username"])) {
        $util = getUtilisateurByUsername($_SESSION["username"]);
        if ($util["username"] == $_SESSION["username"] && $util["password"] == $_SESSION["password"]
        ) {
            $ret = true;
        }
    }
    return $ret;
}
?>