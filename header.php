<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
if(!isset($_SESSION["cart"])) $_SESSION["cart"] = array();

$cartCount = 0;
foreach($_SESSION["cart"] as $k=>$v) $cartCount += $v;

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>BMW katalogas</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="topbar">

  <div class="topbar-left">
    <a href="index.php"><b>Katalogas</b></a>
    <a href="cart.php">Krepšelis (<?php echo $cartCount; ?>)</a>
  </div>

  <div class="topbar-center">
    <form method="get" action="search.php" class="search">
      <input type="text" name="q" placeholder="Paieška..." value="<?php echo isset($_GET['q']) ? h($_GET['q']) : ''; ?>">
      <input type="submit" value="Ieškoti">
    </form>
  </div>

  <div class="topbar-right">
<?php
if (isset($_SESSION["user_id"])) {

    echo "<span class='hello'>Sveiki, <b>".h($_SESSION["username"])."</b></span>";

    $uid = (int)$_SESSION["user_id"];
    $r = mysqli_query($cnn, "SELECT is_admin FROM vartotojai WHERE id=$uid LIMIT 1");
    $a = mysqli_fetch_assoc($r);
    if ($a && (int)$a["is_admin"] == 1) {
        echo "<a href='admin_products.php'>Admin</a>";
    }

    echo "<a href='logout.php'>Atsijungti</a>";

} else {
    echo "<a href='login.php'>Prisijungti</a>";
    echo "<a href='register.php'>Registruotis</a>";
}
?>
</div>


</div>


<div class="wrap">
