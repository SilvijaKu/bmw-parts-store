<?php
include("db.php");
include("header.php");

if(isset($_GET["clear"])){
    $_SESSION["cart"] = array();
    header("Location: cart.php");
    exit;
}
if(isset($_GET["remove"])){
    $id = (int)$_GET["remove"];
    if(isset($_SESSION["cart"][$id])){
        $_SESSION["cart"][$id]--;
        if($_SESSION["cart"][$id] <= 0) unset($_SESSION["cart"][$id]);
    }
    header("Location: cart.php");
    exit;
}

echo "<h2>Krepšelis</h2>";

if(count($_SESSION["cart"]) == 0){
    echo "<p>Krepšelis tuščias.</p>";
    include("footer.php");
    mysqli_close($cnn);
    exit;
}

$ids = array_keys($_SESSION["cart"]);
$in = implode(",", array_map("intval", $ids));
$res = mysqli_query($cnn, "SELECT id, name, price FROM prekes WHERE id IN ($in)");

$map = array();
while($p = mysqli_fetch_assoc($res)){
    $map[(int)$p["id"]] = $p;
}

echo "<table>";
echo "<tr><th>Prekė</th><th>Kaina</th><th>Kiekis</th><th>Suma</th><th></th></tr>";

$total = 0;
foreach($_SESSION["cart"] as $id=>$qty){
    $id = (int)$id;
    if(!isset($map[$id])) continue;

    $name = $map[$id]["name"];
    $price = (float)$map[$id]["price"];
    $sum = $price * (int)$qty;
    $total += $sum;

    echo "<tr>";
    echo "<td>".h($name)."</td>";
    echo "<td>".number_format($price,2)." €</td>";
    echo "<td>".(int)$qty."</td>";
    echo "<td><b>".number_format($sum,2)." €</b></td>";
    echo "<td><a class='btn2' href='cart.php?remove=".$id."'>Pašalinti 1</a></td>";
    echo "</tr>";
}

echo "<tr><td colspan='3' style='text-align:right;'><b>Iš viso</b></td><td><b>".number_format($total,2)." €</b></td><td></td></tr>";
echo "</table>";

echo "<div class='cart-actions'>";
echo "<a class='btn2' href='cart.php?clear=1'>Išvalyti krepšelį</a>";
echo "<a class='btn2' href='checkout.php'>Pirkti</a>";
echo "</div>";


include("footer.php");
mysqli_close($cnn);
?>
