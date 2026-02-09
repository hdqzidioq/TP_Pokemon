<?php
    $pokemons = getAllPokemons();
?>
<?php
 foreach ($pokemons as $poke) {
    ?>
    <a href="index.php?action=detail&id=<?=$poke["pokedex_id"]?>">
    <li>
        <h2><b><?= $poke["name"]["fr"]?> #<?=$poke["pokedex_id"]?></b></h2>
        <img src=<?= $poke["sprites"]["regular"]?> alt="">
        <?php foreach ($poke["types"] as $type) {?>
            <div class="type">
                <p><?=$type["name"]?></p>
                <img src=<?= $type["image"]?> alt="">
            </div>
        <?php
        }
        ?>
    </li>
    </a>

<?php
}
?>