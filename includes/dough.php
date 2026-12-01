<?php
$user = 'Carlos';
$greet = 'Hey!';

if ($user) {
    $greet = 'Hey! ' . $user;
}

$product = "Cookie Dough";

$cost = 10;

$totals = [];
for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $discount = ($subtotal/100) * ($i * 4);
    $totals [$i] = $subtotal - $discount; 
}

require 'header.php';?>

<p><?= $greet ?></p>

<h2><?= $product ?> Discounts</h2>

<table>
    <tr>
        <th>
            Packs
        </th>
        <th>
            Prices
        </th>
    </tr>
<?php foreach ($totals as $quantity => $price) {
    ?>
    <tr>
        <td><?=$quantity ?> pack <?= ($quantity == 1) ? '' : '/s' ?></td>
        <td>
            <?= number_format($price,2) ?>
        </td>
    </tr>
<?php } ?>
</table>

<?php include 'footer.php'; ?>