<?php
include("db.php");
include("header.php");

if(!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }
$uid = (int)$_SESSION["user_id"];
$r = mysqli_query($cnn, "SELECT is_admin FROM vartotojai WHERE id=$uid LIMIT 1");
$a = mysqli_fetch_assoc($r);
if(!$a || (int)$a["is_admin"]!=1) die("Nėra teisių.");

$klaida = "";
$ok = "";

if(isset($_POST["save"])){
    $id = (int)$_POST["id"];
    $title = isset($_POST["title"]) ? trim($_POST["title"]) : "";
    $kodas = isset($_POST["kodas"]) ? trim($_POST["kodas"]) : "";


    if($title=="" || $kodas==""){
        $klaida = "Neužpildyti laukai.";
    } elseif(!preg_match("/^[a-z0-9_]+$/", $kodas)){
        $klaida = "kodas turi būti: a-z, 0-9, _";
    } else {
        $t = mysqli_real_escape_string($cnn, $title);
        $s = mysqli_real_escape_string($cnn, $kodas);

        if($id==0){
            mysqli_query($cnn, "INSERT INTO kategorijos (kodas,title) VALUES ('$s','$t')");
            $ok = "Kategorija sukurta.";
        } else {
            mysqli_query($cnn, "UPDATE kategorijos SET kodas='$s', title='$t' WHERE id=$id");
            $ok = "Kategorija atnaujinta.";
        }
    }
}

$edit = array("id"=>0,"title"=>"","kodas"=>"");
if(isset($_GET["id"])){
    $eid = (int)$_GET["id"];
    $res = mysqli_query($cnn, "SELECT * FROM kategorijos WHERE id=$eid LIMIT 1");
    $row = mysqli_fetch_assoc($res);
    if($row) $edit = $row;
}

echo "<h2>Admin - Kategorijos</h2>";
echo "<p><a class='btn2' href='admin_products.php'>Eiti į prekes</a></p>";

if($klaida!="") echo "<p style='color:red'><b>".h($klaida)."</b></p>";
if($ok!="") echo "<p style='color:green'><b>".h($ok)."</b></p>";
?>

<form method="post">
<table>
    <tr>
        <td>Pavadinimas:</td>
        <td><input type="text" name="title" value="<?php echo h($edit["title"]); ?>"></td>
    </tr>
    <tr>
        <td>kodas:</td>
        <td><input type="text" name="kodas" value="<?php echo h($edit["kodas"]); ?>"></td>
    </tr>
    <tr>
        <td></td>
        <td>
            <input type="hidden" name="id" value="<?php echo (int)$edit["id"]; ?>">
            <input type="submit" name="save" value="Išsaugoti">
        </td>
    </tr>
</table>
</form>

<hr>

<?php
$res = mysqli_query($cnn, "SELECT * FROM kategorijos ORDER BY id ASC");

echo "<table>";
echo "<tr><th>ID</th><th>kodas</th><th>Pavadinimas</th><th></th></tr>";
while($c = mysqli_fetch_assoc($res)){
    echo "<tr>";
    echo "<td>".(int)$c["id"]."</td>";
    echo "<td>".h($c["kodas"])."</td>";
    echo "<td>".h($c["title"])."</td>";
    echo "<td><a class='btn2' href='admin_categories.php?id=".(int)$c["id"]."'>Redaguoti</a></td>";
    echo "</tr>";
}
echo "</table>";

include("footer.php");
mysqli_close($cnn);
?>
