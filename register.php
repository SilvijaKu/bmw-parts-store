<?php
include("db.php");
include("header.php");

$klaida = "";
$ok = "";

$username = "";
$email = "";
$pass1 = "";
$pass2 = "";

if (isset($_POST["username"])) $username = trim($_POST["username"]);
if (isset($_POST["email"])) $email = trim($_POST["email"]);
if (isset($_POST["pass1"])) $pass1 = $_POST["pass1"];
if (isset($_POST["pass2"])) $pass2 = $_POST["pass2"];

echo "<h2>Registracija</h2>";

if (isset($_POST["reg"])) {

    if ($username == "" || $email == "" || $pass1 == "" || $pass2 == "") {
        $klaida = "Užpildykite visus laukus.";
    }
    else if (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $username)) {
        $klaida = "Vartotojo vardas: 3–20 simbolių (raidės, skaičiai, _).";
    }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $klaida = "Neteisingas el. paštas.";
    }
    else if (strlen($pass1) < 6) {
        $klaida = "Slaptažodis per trumpas (min 6 simboliai).";
    }
    else if ($pass1 != $pass2) {
        $klaida = "Slaptažodžiai nesutampa.";
    }
    else {
        $uSql = mysqli_real_escape_string($cnn, $username);
        $eSql = mysqli_real_escape_string($cnn, $email);
        $res = mysqli_query($cnn, "SELECT id FROM vartotojai WHERE username='$uSql' OR email='$eSql' LIMIT 1");
        $exists = mysqli_fetch_assoc($res);

        if ($exists) {
            $klaida = "Toks vartotojas arba el. paštas jau yra.";
        } else {
            $password = password_hash($pass1, PASSWORD_DEFAULT);

            mysqli_query($cnn, "INSERT INTO vartotojai (username, email, password)
                                VALUES ('$uSql', '$eSql', '".mysqli_real_escape_string($cnn, $password)."')");

            $ok = "Registracija sėkminga. Dabar galite prisijungti.";
            $username = "";
            $email = "";
        }
    }
}

if ($klaida != "") {
    echo "<p style='color:red'><b>".h($klaida)."</b></p>";
}
if ($ok != "") {
    echo "<p style='color:green'><b>".h($ok)."</b></p>";
}
?>

<div class="card">
<form method="post">
    Vartotojo vardas:<br>
    <input type="text" name="username" value="<?php echo h($username); ?>"><br><br>

    El. paštas:<br>
    <input type="text" name="email" value="<?php echo h($email); ?>"><br><br>

    Slaptažodis:<br>
    <input type="password" name="pass1"><br><br>

    Pakartoti slaptažodį:<br>
    <input type="password" name="pass2"><br><br>

    <input type="submit" name="reg" value="Registruotis">
</form>
</div>

<?php
include("footer.php");
mysqli_close($cnn);
?>
