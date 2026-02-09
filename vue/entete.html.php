<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
        <title><?php echo $titre ?></title>
        <style type="text/css">
            @import url("css/base.css");
            @import url("css/form.css");
            @import url("css/cgu.css");
            @import url("css/corps.css");
        </style>
        <link href="https://fonts.googleapis.com/css?family=Lobster" rel="stylesheet">
    </head>
    <body>
    <nav>
            <ul>
                <li><a href="./?action=accueil">Accueil</a></li>
                <li><a href="./?action=list">Pokemon List</a></li>
                <li><a href="./?action=detail">Pokemon Detail</a></li>
                
                <?php
                    if (isLoggedOn() == true) {
                ?>
                        <li><a href="./?action=deconnexion">Deconnexion</a></li>
                <?php
                    } else {
                ?>
                        <li><a href="./?action=connexion">Connexion</a></li>
                <?php
                    } 
                ?>

            </ul>


    <div id="corps">