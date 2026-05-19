<?php
include("db.php");
include("header.php");

if(!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }
$uid = (int)$_SESSION["user_id"];
$r = mysqli_query($cnn, "SELECT is_admin FROM vartotojai WHERE id=$uid LIMIT 1");
$a = mysqli_fetch_assoc($r);
if(!$a || (int)$a["is_admin"]!=1) die("Nėra teisių.");

if(!isset($_GET["id"])) die("Nėra ID.");
$oid = (int)$_GET["id"];

if(isset($_GET["action"])){
    $action = $_GET["action"];

    if($action=="patvirtinti"){
        mysqli_query($cnn, "UPDATE uzsakymai SET statusas='patvirtintas' WHERE id=$oid");
    }
    if($action=="atsaukti"){
        mysqli_query($cnn, "UPDATE uzsakymai SET statusas='atsauktas' WHERE id=$oid");
    }

    $rq = mysqli_query($cnn, "SELECT u.id, u.statusas, us.email
                             FROM uzsakymai u
                             JOIN vartotojai us ON us.id=u.vartotojo_id
                             WHERE u.id=$oid LIMIT 1");
    $o2 = mysqli_fetch_assoc($rq);
    if($o2 && $o2["email"]!=""){
        $subj = "Užsakymo statusas (ID: ".$o2["id"].")";
        $msg  = "Jūsų užsakymo statusas: ".$o2["statusas"]."\n";
        @mail($o2["email"], $subj, $msg);
    }

    header("Location: admin_order.php?id=".$oid);
    exit;
}

$ro = mysqli_query($cnn, "SELECT u.*, us.username
                          FROM uzsakymai u
                          JOIN vartotojai us ON us.id=u.vartotojo_id
                          WHERE u.id=$oid LIMIT 1");
$o = mysqli_fetch_assoc($ro);
if(!$o) die("Užsakymas nerastas.");

echo "<h2>Užsakymas #".(int)$o["id"]."</h2>";
echo "<p><a class='btn2' href='admin_orders.php'>← Visi užsakymai</a></p>";

echo "<div class='card'>";
echo "<p><b>Vartotojas:</b> ".h($o["username"])."</p>";
echo "<p><b>Data:</b> ".h($o["data_laikas"])."</p>";
echo "<p><b>Statusas:</b> ".h($o["statusas"])."</p>";
echo "<p><b>Vardas Pavardė:</b> ".h($o["vardas_pavarde"])."</p>";
echo "<p><b>Adresas:</b> ".h($o["adresas"]).", ".h($o["miestas"])."</p>";
echo "<p><b>Mokėjimas:</b> ".h($o["mokejimas"])."</p>";
echo "<p><b>Suma:</b> ".number_format((float)$o["suma"],2)." €</p>";

echo "<p>";
echo "<a class='btn2' href='admin_order.php?id=".$oid."&action=patvirtinti'>Patvirtinti</a> ";
echo "<a class='btn2' href='admin_order.php?id=".$oid."&action=atsaukti'>Atšaukti</a>";
echo "</p>";
echo "</div>";

$res = mysqli_query($cnn, "SELECT * FROM uzsakymo_prekes WHERE uzsakymo_id=$oid");
echo "<table>";
echo "<tr><th>Prekė</th><th>Kaina</th><th>Kiekis</th><th>Suma</th></tr>";
while($it = mysqli_fetch_assoc($res)){
    $line = (float)$it["kaina"] * (int)$it["kiekis"];
    echo "<tr>";
    echo "<td>".h($it["prekes_pavadinimas"])."</td>";
    echo "<td>".number_format((float)$it["kaina"],2)." €</td>";
    echo "<td>".(int)$it["kiekis"]."</td>";
    echo "<td>".number_format($line,2)." €</td>";
    echo "</tr>";
}
echo "</table>";

include("footer.php");
mysqli_close($cnn);
?>
