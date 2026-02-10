<?php
    if (isset($_GET["id"])) {
        $id = $_GET["id"];
    }
    $poke = showOnePokemonById($id);
?>
    <h2><b><?= $poke["name"]["fr"]?> #<?=$poke["pokedex_id"]?></b></h2>
    <div class="images">
        <img src=<?= $poke["sprites"]["regular"]?> alt="">
        <?php if(!empty($poke["sprites"]["shiny"])) {?>
            <img src=<?= $poke["sprites"]["shiny"]?> alt="">
        <?php } ?>
        <?php if(!empty($poke["sprites"]["gmax"]["regular"])) {?>
            <img src=<?= $poke["sprites"]["gmax"]["regular"]?> alt="">
        <?php } ?>
        <?php if(!empty($poke["sprites"]["gmax"]["shiny"])) {?>
            <img src=<?= $poke["sprites"]["gmax"]["shiny"]?> alt="">
        <?php } ?>
    </div>
    <div class="types">
        <?php foreach ($poke["types"] as $type) {?>
            <div class="type">
                <p><?=$type["name"]?></p>
                <img src=<?= $type["image"]?> alt="">
            </div>
        <?php } ?>
    </div>
    <a href="index.php?action=aimer&id=<?=$poke["pokedex_id"]?>">gzqd</a>
    <div class="info">
        <h3>Informations :</h3>
        <p>Pokedex ID : <?=$poke["pokedex_id"]?></p>
        <p>Generation : <?=$poke["generation"]?></p>
        <p>Nom JP : <?=$poke["name"]["jp"]?></p>
        <p>Nom EN : <?=$poke["name"]["en"]?></p>
    </div>