<?php
include("db.php");
include("header.php");

$klaida = "";
$username = "";
$pass = "";

if (isset($_POST["username"])) $username = trim($_POST["username"]);
if (isset($_POST["pass"])) $pass = $_POST["pass"];

echo "<h2>Prisijungimas</h2>";

if (isset($_POST["login"])) {

    if ($username == "" || $pass == "") {
        $klaida = "Įveskite vartotojo vardą ir slaptažodį.";
    } else {

        $uSql = mysqli_real_escape_string($cnn, $username);
        $res = mysqli_query($cnn, "SELECT id, username, password FROM vartotojai WHERE username='$uSql' LIMIT 1");
        $u = mysqli_fetch_assoc($res);

        if ($u && password_verify($pass, $u["password"])) {
            $_SESSION["user_id"] = (int)$u["id"];
            $_SESSION["username"] = $u["username"];

            header("Location: index.php");
            exit;

        } else {
            $klaida = "Neteisingi prisijungimo duomenys.";
        }
    }
}

if ($klaida != "") {
    echo "<p style='color:red'><b>".h($klaida)."</b></p>";
}
?>

<div class="card">
<form method="post">
    Vartotojo vardas:<br>
    <input type="text" name="username" value="<?php echo h($username); ?>"><br><br>

    Slaptažodis:<br>
    <input type="password" name="pass"><br><br>

    <input type="submit" name="login" value="Prisijungti">
</form>
</div>

<?php
include("footer.php");
mysqli_close($cnn);
?>
