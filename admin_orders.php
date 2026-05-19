<?php
include("db.php");
include("header.php");

if(!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }
$uid = (int)$_SESSION["user_id"];
$r = mysqli_query($cnn, "SELECT is_admin FROM vartotojai WHERE id=$uid LIMIT 1");
$a = mysqli_fetch_assoc($r);
if(!$a || (int)$a["is_admin"]!=1) die("Nėra teisių.");

echo "<h2>Admin - Užsakymai</h2>";

$res = mysqli_query($cnn, "SELECT u.id, u.vartotojo_id, u.statusas, u.suma, u.data_laikas, us.username
                           FROM uzsakymai u
                           JOIN vartotojai us ON us.id=u.vartotojo_id
                           ORDER BY u.id DESC");

echo "<table>";
echo "<tr><th>ID</th><th>Vartotojas</th><th>Data</th><th>Statusas</th><th>Suma</th><th></th></tr>";

while($o = mysqli_fetch_assoc($res)){
    echo "<tr>";
    echo "<td>".(int)$o["id"]."</td>";
    echo "<td>".h($o["username"])."</td>";
    echo "<td>".h($o["data_laikas"])."</td>";
    echo "<td>".h($o["statusas"])."</td>";
    echo "<td>".number_format((float)$o["suma"],2)." €</td>";
    echo "<td><a class='btn2' href='admin_order.php?id=".(int)$o["id"]."'>Peržiūrėti</a></td>";
    echo "</tr>";
}

echo "</table>";

include("footer.php");
mysqli_close($cnn);
?>
