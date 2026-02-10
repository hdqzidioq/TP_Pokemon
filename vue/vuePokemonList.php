<?php
    $pokemons = getAllPokemons();
?>
<div class="list">
        <?php
    foreach ($pokemons as $poke) {
        ?>
        <div class="item">
            <a href="index.php?action=detail&id=<?=$poke["pokedex_id"]?>">
            <li>
                <h2><b><?= $poke["name"]["fr"]?> #<?=$poke["pokedex_id"]?></b></h2>
                <img src=<?= $poke["sprites"]["regular"]?> alt="">
                <div class="types">
                    <?php foreach ($poke["types"] as $type) {?>
                    <div class="type">
                        <p><?=$type["name"]?></p>
                        <img src=<?= $type["image"]?> alt="">
                    </div>
                <?php
                }
                ?>
                </div>
            </li>
            </a>
        </div>
    <?php
    }
    ?>
</div>