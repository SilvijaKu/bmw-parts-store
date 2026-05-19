<?php
include("db.php");
include("header.php");

$model = isset($_GET["model"]) ? strtolower($_GET["model"]) : "";
$cat   = isset($_GET["cat"]) ? strtolower($_GET["cat"]) : "";

$q   = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$min = isset($_GET["min"]) ? trim($_GET["min"]) : "";
$max = isset($_GET["max"]) ? trim($_GET["max"]) : "";
$sort= isset($_GET["sort"]) ? $_GET["sort"] : "name_asc";

if(isset($_GET["add"])){
    $id = (int)$_GET["add"];
    if(!isset($_SESSION["cart"][$id])) $_SESSION["cart"][$id] = 0;
    $_SESSION["cart"][$id]++;
    header("Location: category.php?model=".$model."&cat=".$cat);
    exit;
}


$modelSql = mysqli_real_escape_string($cnn, $model);
$catSql   = mysqli_real_escape_string($cnn, $cat);

$m = mysqli_fetch_assoc(mysqli_query($cnn, "SELECT id, code FROM modeliai WHERE code='$modelSql' LIMIT 1"));
$c = mysqli_fetch_assoc(mysqli_query($cnn, "SELECT id, title, kodas FROM kategorijos WHERE kodas='$catSql' LIMIT 1"));

if(!$m || !$c){
    echo "<p>Neteisingas modelis arba kategorija.</p>";
    include("footer.php");
    mysqli_close($cnn);
    exit;
}

echo "<h2>".h(strtoupper($m["code"]))." - ".h($c["title"])."</h2>";
?>

<div class="card">
<form method="get" action="category.php">
    <input type="hidden" name="model" value="<?php echo h($model); ?>">
    <input type="hidden" name="cat" value="<?php echo h($cat); ?>">

    Paieška: <input type="text" name="q" value="<?php echo h($q); ?>">
    Min €: <input type="text" name="min" value="<?php echo h($min); ?>" style="width:90px;">
    Max €: <input type="text" name="max" value="<?php echo h($max); ?>" style="width:90px;">

    Rikiavimas:
    <select name="sort">
        <option value="name_asc"  <?php if($sort=="name_asc") echo "selected"; ?>>A-Z</option>
        <option value="name_desc" <?php if($sort=="name_desc") echo "selected"; ?>>Z-A</option>
        <option value="price_asc" <?php if($sort=="price_asc") echo "selected"; ?>>Kaina ↑</option>
        <option value="price_desc"<?php if($sort=="price_desc") echo "selected"; ?>>Kaina ↓</option>
    </select>

    <input type="submit" value="Taikyti">
</form>
</div>

<?php

$where = "WHERE is_active=1 AND model_id=".$m["id"]." AND category_id=".$c["id"]." ";
if($q != ""){
    $qSql = mysqli_real_escape_string($cnn, $q);
    $where .= "AND (name LIKE '%$qSql%' OR description LIKE '%$qSql%') ";
}
if($min != "" && is_numeric($min)){
    $where .= "AND price >= ".(float)$min." ";
}
if($max != "" && is_numeric($max)){
    $where .= "AND price <= ".(float)$max." ";
}

$order = "ORDER BY name ASC";
if($sort=="name_desc") $order = "ORDER BY name DESC";
if($sort=="price_asc") $order = "ORDER BY price ASC";
if($sort=="price_desc") $order = "ORDER BY price DESC";

$res = mysqli_query($cnn, "SELECT id, name, description, price, image FROM prekes $where $order");

$rows = 0;
echo "<div class='products'>";
while($p = mysqli_fetch_assoc($res)){
    $rows++;

    $img = $p["image"];


if ($img != "" && strpos($img, "images/") !== 0) {
    $img = "images/" . $img;
}

if ($img != "" && file_exists($img)) {
    $imgTag = "<div class='prod-photo' style=\"background-image:url('".h($img)."');\"></div>";
} else {
    $imgTag = "<div class='prod-photo'></div>";
}


    echo "<div class='prod'>";
    echo $imgTag;
    echo "<h3>".h($p["name"])."</h3>";
    echo "<p><small>".h($p["description"])."</small></p>";
    echo "<p><b>".number_format((float)$p["price"],2)." €</b></p>";
    echo "<a class='btn' href='category.php?model=".h($model)."&cat=".h($cat)."&add=".(int)$p["id"]."'>Į krepšelį</a>";
    echo "</div>";
}
echo "</div>";

if($rows == 0){
    echo "<p>Prekių nerasta.</p>";
}
?>

<p style="margin-top:12px;">
    <a class="btn2" href="model.php?model=<?php echo h($model); ?>">← Atgal į kategorijas</a>
</p>

<?php
include("footer.php");
mysqli_close($cnn);
?>
