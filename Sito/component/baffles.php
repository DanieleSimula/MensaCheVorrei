<?php
/*
 * Sfondo decorativo "baffle": pannelli sospesi sfalsati e sovrapposti.
 * Va messo dentro un contenitore con position: relative (es. .hero).
 *
 * Variabili opzionali da impostare prima dell'include:
 *   $bafflesCount  numero di pannelli (default 16)
 *   $bafflesSeed   seme per variare la composizione (default 7)
 */
$count = $bafflesCount ?? 16;
$seed = $bafflesSeed ?? 7;

// palette ricavata dalla foto dei pannelli
$palette = ['#c9e83c', '#b4d437', '#a9cb36', '#86a52c', '#6a8a2a', '#4d6b27', '#2f5a2a', '#1d4023'];

mt_srand($seed);
?>
<div class="baffles" aria-hidden="true">
    <?php for ($i = 0; $i < $count; $i++):
        $y = round(($i / $count) * 82 + mt_rand(-3, 3), 1);   // scende come nella foto
        $h = mt_rand(46, 84);                                   // altezza in px
        $w = mt_rand(34, 62);                                   // larghezza in %
        $x = mt_rand(-12, 100 - $w + 12);                       // sfalsamento orizzontale
        $c = $palette[mt_rand(0, count($palette) - 1)];
        ?>
        <div class="baffle" style="--x:<?= $x ?>%;--y:<?= $y ?>%;--w:<?= $w ?>%;--h:<?= $h ?>px;--c:<?= $c ?>"></div>
    <?php endfor; ?>
    <div class="baffles-light"></div>
</div>
