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
    $model_id = (int)$_POST["model_id"];
    $category_id = (int)$_POST["category_id"];
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = trim($_POST["price"]);
    $is_active = isset($_POST["is_active"]) ? 1 : 0;

    if($model_id==0 || $category_id==0 || $name=="" || $price=="" || !is_numeric($price)){
        $klaida = "Trūksta laukų (modelis/kategorija/pavadinimas/kaina).";
    } else {

        $n = mysqli_real_escape_string($cnn, $name);
        $d = mysqli_real_escape_string($cnn, $description);
        $p = (float)$price;

        $imgPath = "";
        if(isset($_FILES["image"]) && $_FILES["image"]["name"]!=""){
            $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
            if($ext=="jpg" || $ext=="jpeg" || $ext=="png" || $ext=="gif"){
                if($_FILES["image"]["size"] <= 1024*1024){
                    $newName = "p_".time()."_".rand(1000,9999).".".$ext;
                    $dest = "images/".$newName;
                    if(move_uploaded_file($_FILES["image"]["tmp_name"], $dest)){
                        $imgPath = $dest;
                    }
                } else {
                    $klaida = "Nuotrauka per didelė (max 1MB).";
                }
            } else {
                $klaida = "Netinkamas formatas (jpg/png/gif).";
            }
        }

        if($klaida==""){
            if($id==0){
                $imgSql = mysqli_real_escape_string($cnn, $imgPath);
                mysqli_query($cnn, "INSERT INTO prekes (model_id,category_id,name,description,price,image,is_active)
                                    VALUES ($model_id,$category_id,'$n','$d',$p,'$imgSql',$is_active)");
                $ok = "Prekė sukurta.";
            } else {
                if($imgPath!=""){
                    $imgSql = mysqli_real_escape_string($cnn, $imgPath);
                    mysqli_query($cnn, "UPDATE prekes SET
                        model_id=$model_id,
                        category_id=$category_id,
                        name='$n',
                        description='$d',
                        price=$p,
                        image='$imgSql',
                        is_active=$is_active
                        WHERE id=$id");
                } else {
                    mysqli_query($cnn, "UPDATE prekes SET
                        model_id=$model_id,
                        category_id=$category_id,
                        name='$n',
                        description='$d',
                        price=$p,
                        is_active=$is_active
                        WHERE id=$id");
                }
                $ok = "Prekė atnaujinta.";
            }
        }
    }
}

$edit = array(
    "id"=>0,"model_id"=>0,"category_id"=>0,
    "name"=>"","description"=>"","price"=>"","image"=>"","is_active"=>1
);
if(isset($_GET["id"])){
    $eid = (int)$_GET["id"];
    $res = mysqli_query($cnn, "SELECT * FROM prekes WHERE id=$eid LIMIT 1");
    $row = mysqli_fetch_assoc($res);
    if($row) $edit = $row;
}

echo "<h2>Admin – Prekės</h2>";

echo "<div class='admin-actions'>";
echo "<a class='btn2' href='admin_categories.php'>Eiti į kategorijas</a>";
echo "<a class='btn2' href='admin_orders.php'>Užsakymai</a>";
echo "</div>";


if($klaida!="") echo "<p style='color:red'><b>".h($klaida)."</b></p>";
if($ok!="") echo "<p style='color:green'><b>".h($ok)."</b></p>";


$models = mysqli_query($cnn, "SELECT id, code FROM modeliai ORDER BY code ASC");
$cats   = mysqli_query($cnn, "SELECT id, title FROM kategorijos ORDER BY id ASC");
?>

<form method="post" enctype="multipart/form-data">
<table>
    <tr>
        <td>Modelis:</td>
        <td>
            <select name="model_id">
                <option value="0"> pasirinkti </option>
                <?php while($m=mysqli_fetch_assoc($models)){ ?>
                    <option value="<?php echo (int)$m["id"]; ?>" <?php if((int)$edit["model_id"]==(int)$m["id"]) echo "selected"; ?>>
                        <?php echo h(strtoupper($m["code"])); ?>
                    </option>
                <?php } ?>
            </select>
        </td>
    </tr>

    <tr>
        <td>Kategorija:</td>
        <td>
            <select name="category_id">
                <option value="0"> pasirinkti </option>
                <?php while($c=mysqli_fetch_assoc($cats)){ ?>
                    <option value="<?php echo (int)$c["id"]; ?>" <?php if((int)$edit["category_id"]==(int)$c["id"]) echo "selected"; ?>>
                        <?php echo h($c["title"]); ?>
                    </option>
                <?php } ?>
            </select>
        </td>
    </tr>

    <tr>
        <td>Pavadinimas:</td>
        <td><input type="text" name="name" value="<?php echo h($edit["name"]); ?>"></td>
    </tr>

    <tr>
        <td>Aprašymas:</td>
        <td><textarea name="description" rows="4" style="width:350px;"><?php echo h($edit["description"]); ?></textarea></td>
    </tr>

    <tr>
        <td>Kaina (€):</td>
        <td><input type="text" name="price" value="<?php echo h($edit["price"]); ?>"></td>
    </tr>

    <tr>
        <td>Nuotrauka:</td>
        <td>
            <input type="file" name="image"><br>
            <?php if($edit["image"]!="") echo "<small>Dabar: ".h($edit["image"])."</small>"; ?>
        </td>
    </tr>

    <tr>
        <td>Aktyvi:</td>
        <td><input type="checkbox" name="is_active" <?php if((int)$edit["is_active"]==1) echo "checked"; ?>></td>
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
$sql = "SELECT p.id, p.name, p.price, p.is_active, m.code AS model_code, c.title AS cat_title
        FROM prekes p
        JOIN modeliai m ON m.id=p.model_id
        JOIN kategorijos c ON c.id=p.category_id
        ORDER BY p.id DESC";
$res = mysqli_query($cnn, $sql);

echo "<table>";
echo "<tr><th>ID</th><th>Prekė</th><th>Modelis</th><th>Kategorija</th><th>Kaina</th><th>Aktyvi</th><th></th></tr>";
while($p = mysqli_fetch_assoc($res)){
    echo "<tr>";
    echo "<td>".(int)$p["id"]."</td>";
    echo "<td>".h($p["name"])."</td>";
    echo "<td>".h(strtoupper($p["model_code"]))."</td>";
    echo "<td>".h($p["cat_title"])."</td>";
    echo "<td>".number_format((float)$p["price"],2)." €</td>";
    echo "<td>".((int)$p["is_active"]==1 ? "taip" : "ne")."</td>";
    echo "<td><a class='btn2' href='admin_products.php?id=".(int)$p["id"]."'>Redaguoti</a></td>";
    echo "</tr>";
}
echo "</table>";

include("footer.php");
mysqli_close($cnn);
?>
