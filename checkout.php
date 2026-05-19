<?php
include("db.php");
include("header.php");

if(!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }
if(!isset($_SESSION["cart"]) || count($_SESSION["cart"])==0){
    echo "<h2>Pirkimas</h2><p>Krepšelis tuščias.</p>";
    include("footer.php");
    exit;
}

$uid = (int)$_SESSION["user_id"];
$klaida = "";
$ok = "";

$vardas_pavarde = isset($_POST["vardas_pavarde"]) ? trim($_POST["vardas_pavarde"]) : "";
$adresas        = isset($_POST["adresas"]) ? trim($_POST["adresas"]) : "";
$miestas        = isset($_POST["miestas"]) ? trim($_POST["miestas"]) : "";
$mokejimas      = isset($_POST["mokejimas"]) ? trim($_POST["mokejimas"]) : "grynais";

if(isset($_POST["pirkti"])){

    if($vardas_pavarde=="" || $adresas=="" || $miestas==""){
        $klaida = "Užpildykite vardą, adresą ir miestą.";
    } else {

        $ru = mysqli_query($cnn, "SELECT email FROM vartotojai WHERE id=$uid LIMIT 1");
        $uu = mysqli_fetch_assoc($ru);
        $email = $uu ? $uu["email"] : "";

        $ids = array();
        foreach($_SESSION["cart"] as $pid=>$qty){
            $ids[] = (int)$pid;
        }
        $idList = implode(",", $ids);

        $res = mysqli_query($cnn, "SELECT id, name, price FROM prekes WHERE id IN ($idList) AND is_active=1");
        $products = array();
        while($p = mysqli_fetch_assoc($res)){
            $products[(int)$p["id"]] = $p;
        }

        $suma = 0;
        foreach($_SESSION["cart"] as $pid=>$qty){
            $pid = (int)$pid;
            $qty = (int)$qty;
            if(isset($products[$pid])){
                $suma += (float)$products[$pid]["price"] * $qty;
            }
        }

        $vp = mysqli_real_escape_string($cnn, $vardas_pavarde);
        $ad = mysqli_real_escape_string($cnn, $adresas);
        $mi = mysqli_real_escape_string($cnn, $miestas);
        $mo = mysqli_real_escape_string($cnn, $mokejimas);
        $su = (float)$suma;

        mysqli_query($cnn, "INSERT INTO uzsakymai (vartotojo_id, vardas_pavarde, adresas, miestas, mokejimas, suma)
                            VALUES ($uid, '$vp', '$ad', '$mi', '$mo', $su)");
        $uzsakymo_id = mysqli_insert_id($cnn);

        foreach($_SESSION["cart"] as $pid=>$qty){
            $pid = (int)$pid;
            $qty = (int)$qty;
            if(isset($products[$pid])){
                $pav = mysqli_real_escape_string($cnn, $products[$pid]["name"]);
                $kaina = (float)$products[$pid]["price"];
                mysqli_query($cnn, "INSERT INTO uzsakymo_prekes (uzsakymo_id, prekes_id, prekes_pavadinimas, kaina, kiekis)
                                    VALUES ($uzsakymo_id, $pid, '$pav', $kaina, $qty)");
            }
        }

        $_SESSION["cart"] = array();

        if($email != ""){
            $subj = "Užsakymas gautas (ID: $uzsakymo_id)";
            $msg  = "Jūsų užsakymas priimtas.\nUžsakymo ID: $uzsakymo_id\nSuma: ".number_format($suma,2)." EUR\n";
            @mail($email, $subj, $msg);
        }

        $ok = "Užsakymas priimtas! Užsakymo ID: ".$uzsakymo_id;
    }
}

echo "<h2>Pirkimas</h2>";
if($klaida!="") echo "<p style='color:red'><b>".h($klaida)."</b></p>";
if($ok!="") echo "<p style='color:green'><b>".h($ok)."</b></p>";

if($ok==""){
?>
<div class="card">
<form method="post">
<table>
    <tr><td>Vardas Pavardė:</td><td><input type="text" name="vardas_pavarde" value="<?php echo h($vardas_pavarde); ?>"></td></tr>
    <tr><td>Adresas:</td><td><input type="text" name="adresas" value="<?php echo h($adresas); ?>"></td></tr>
    <tr><td>Miestas:</td><td><input type="text" name="miestas" value="<?php echo h($miestas); ?>"></td></tr>
    <tr>
        <td>Mokėjimas:</td>
        <td>
            <select name="mokejimas">
                <option value="grynais" <?php if($mokejimas=="grynais") echo "selected"; ?>>Grynais</option>
                <option value="kortele" <?php if($mokejimas=="kortele") echo "selected"; ?>>Kortele</option>
            </select>
        </td>
    </tr>
    <tr><td></td><td><input type="submit" name="pirkti" value="Patvirtinti užsakymą"></td></tr>
</table>
</form>
</div>
<?php
}

include("footer.php");
mysqli_close($cnn);
?>
