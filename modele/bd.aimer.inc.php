<?php

include_once "bd.inc.php";

function getAimerById($userId, $idP){
    try {
        $cnx = connexionPDO();
        $req = $cnx->prepare("select * from user_pokemon where user_id=:userId and  pokemon_id=:idP");
        $req->bindValue(':idP', $idP, PDO::PARAM_INT);
        $req->bindValue(':user_id', $userId, PDO::PARAM_STR);
        
        $req->execute();
        $resultat = $req->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        print "Erreur !: " . $e->getMessage();
        die();
    }
    return $resultat;
}

function addAimer($userId, $idP) {
    try {
        $cnx = connexionPDO();
        $req = $cnx->prepare("insert into user_pokemon (user_id, pokemon_id) values(:userId,:idP)");
        $req->bindValue(':idP', $idP, PDO::PARAM_INT);
        $req->bindValue(':userId', $userId, PDO::PARAM_INT);
        
        $resultat = $req->execute();
    } catch (PDOException $e) {
        print "Erreur !: " . $e->getMessage();
        die();
    }
    return $resultat;
}

function delAimer($userId, $idP) {
    $resultat = -1;
    try {
        $cnx = connexionPDO();

        $req = $cnx->prepare("delete from user_pokemon where pokemon_id=:idP and user_id=:userId");
        $req->bindValue(':idP', $idP, PDO::PARAM_INT);
        $req->bindValue(':userId', $userId, PDO::PARAM_STR);
        
        $resultat = $req->execute();
    } catch (PDOException $e) {
        print "Erreur !: " . $e->getMessage();
        die();
    }
    return $resultat;
}


if ($_SERVER["SCRIPT_FILENAME"] == __FILE__) {
    // prog principal de test
    header('Content-Type:text/plain');

    echo "\n getAimerById(mailU, idR) : \n";
    print_r(getAimerById("mathieu.capliez@gmail.com", 1));

    echo "\n addAimer(\"mathieu.capliez@gmail.com\",1) : \n";
    print_r(addAimer("mathieu.capliez@gmail.com", 1));

    
}
?>