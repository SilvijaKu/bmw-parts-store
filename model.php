<?php
include("db.php");
include("header.php");

$model = isset($_GET["model"]) ? strtolower($_GET["model"]) : "";

$modelSql = mysqli_real_escape_string($cnn, $model);
$m = mysqli_fetch_assoc(mysqli_query($cnn, "SELECT id, code, name, description FROM modeliai WHERE code='$modelSql' LIMIT 1"));

if(!$m){
    echo "<p>Nerastas modelis.</p>";
    include("footer.php");
    mysqli_close($cnn);
    exit;
}

echo "<h2>".h(strtoupper($m["code"]))."</h2>";
echo "<p>".h($m["description"])."</p>";

// kategorijos iš DB
$res = mysqli_query($cnn, "SELECT kodas, title FROM kategorijos ORDER BY id ASC");
?>
<h3>Kategorijos</h3>

<div class="cats">
<?php
while($c = mysqli_fetch_assoc($res)){
    $kodas = $c["kodas"];

    echo "<a class='cat' href='category.php?model=".h($m["code"])."&cat=".h($kodas)."'>";
    echo "<div class='cat-img' style=\"background-image:url('images/cat_$kodas.jpg');\"></div>";

    echo "<b>".h($c["title"])."</b><br><small>Rodyti prekes</small>";
    echo "</a>";
}
?>
</div>

<?php
while($c = mysqli_fetch_assoc($res)){
    echo "<a class='cat' href='category.php?model=".h($m["code"])."&cat=".h($c["kodas"])."'>";
    echo "<b>".h($c["title"])."</b><br><small>Rodyti prekes</small>";
    echo "</a>";
}
?>
</div>

<p style="margin-top:12px;">
    <a class="btn2" href="index.php">← Atgal</a>
</p>

<?php
include("footer.php");
mysqli_close($cnn);
?>
