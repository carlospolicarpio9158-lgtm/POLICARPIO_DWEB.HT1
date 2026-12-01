<?php

$username = 'Carlos';
$pagbati = 'Hey! ' . $username;

$offer = ['Original Flavor', 3, 100, 120];

$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
?>
<?php require 'header.php'; ?>

<h2><?= $pagbati ?></h2>

<div class="save"><p>Save $<?=$saving ?></p></div>

<p>Buy <?= $offer[1] ?> pieces of <?=$offer[0] ?> and get a Special deal!</p>

<p>Offer price: <?= $offer_price ?>
    (regular price: $ <?= $reg_price?>)</p>

<?php include 'footer.php'; ?>