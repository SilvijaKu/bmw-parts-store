<?php
include("db.php");
include("header.php");

$q = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$min = isset($_GET["min"]) ? trim($_GET["min"]) : "";
$max = isset($_GET["max"]) ? trim($_GET["max"]) : "";
$sort = isset($_GET["sort"]) ? $_GET["sort"] : "name_asc";

echo "<h2>Paieška</h2>";

echo "<div class='card'>";
echo "<form method='get' action='search.php'>";
echo "Tekstas: <input type='text' name='q' value='".h($q)."'> ";
echo "Min €: <input type='text' name='min' value='".h($min)."' style='width:90px;'> ";
echo "Max €: <input type='text' name='max' value='".h($max)."' style='width:90px;'> ";
echo "Rikiavimas: <select name='sort'>";
echo "<option value='name_asc' ".($sort=="name_asc"?"selected":"").">A-Z</option>";
echo "<option value='name_desc' ".($sort=="name_desc"?"selected":"").">Z-A</option>";
echo "<option value='price_asc' ".($sort=="price_asc"?"selected":"").">Kaina ↑</option>";
echo "<option value='price_desc' ".($sort=="price_desc"?"selected":"").">Kaina ↓</option>";
echo "</select> ";
echo "<input type='submit' value='Ieškoti'>";
echo "</form>";
echo "</div>";

$where = "WHERE p.is_active=1 ";
if($q != ""){
    $qSql = mysqli_real_escape_string($cnn, $q);
    $where .= "AND (p.name LIKE '%$qSql%' 
            OR p.description LIKE '%$qSql%' 
            OR m.code LIKE '%$qSql%' 
            OR c.title LIKE '%$qSql%') ";
}
if($min != "" && is_numeric($min)){
    $where .= "AND p.price >= ".(float)$min." ";
}
if($max != "" && is_numeric($max)){
    $where .= "AND p.price <= ".(float)$max." ";
}

$order = "ORDER BY p.name ASC";
if($sort=="name_desc") $order = "ORDER BY p.name DESC";
if($sort=="price_asc") $order = "ORDER BY p.price ASC";
if($sort=="price_desc") $order = "ORDER BY p.price DESC";

$sql = "SELECT p.id, p.name, p.description, p.price, p.image,
               m.code AS model_code,
               c.kodas AS cat_kodas,
               c.title AS cat_title
        FROM prekes p
        JOIN modeliai m ON m.id=p.model_id
        JOIN kategorijos c ON c.id=p.category_id
        $where
        $order";

$res = mysqli_query($cnn, $sql);

$k = 0;
echo "<div class='products'>";

while($r = mysqli_fetch_assoc($res)){
    $k++;

    $img = $r["image"];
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

    echo "<h3>".h($r["name"])."</h3>";
    echo "<p><small>".h($r["description"])."</small></p>";
    echo "<p><b>".number_format((float)$r["price"],2)." €</b></p>";

    echo "<p><small>Modelis: <b>".h(strtoupper($r["model_code"]))."</b> | Kategorija: ".h($r["cat_title"])."</small></p>";

    echo "<a class='btn2' href='category.php?model=".h($r["model_code"])."&cat=".h($r["cat_kodas"])."'>Atidaryti</a>";
    echo "</div>";
}

echo "</div>";

if($k == 0){
    echo "<p>Nieko nerasta.</p>";
}

include("footer.php");
mysqli_close($cnn);
?>
