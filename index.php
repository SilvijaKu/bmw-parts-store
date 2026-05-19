<?php
include("db.php");
include("header.php");

$res = mysqli_query($cnn, "SELECT code, name, description FROM modeliai ORDER BY code ASC");
?>
<h2>BMW</h2>
<p>Pasirink modelį:</p>

<div class="grid4">
<?php
while($m = mysqli_fetch_assoc($res)){
    $code = $m["code"];
    $title = strtoupper($code);

    echo "<a class='tile' href='model.php?model=".h($code)."'>";
    echo "<div class='tile-bg' style=\"background-image:url('images/$code.jpg');\"></div>";
    echo "<div class='tile-text'><b>".h($title)."</b><br><small>".h($m["description"])."</small></div>";
    echo "</a>";
}
?>
</div>

<div class="card">
    <b>Apie mus</b>
    <p>BMW dalių katalogas, skirtas greitai rasti tinkamas prekes pagal automobilio modelį ir kategoriją. 
    Puslapyje galima pasirinkti modelį (E36, E46, E60, E90), 
    peržiūrėti kategorijas, filtruoti ir rikiuoti prekes pagal kainą bei atlikti paiešką.
    Pasirinktas prekes galima įsidėti į krepšelį.</p>
</div>

<?php
include("footer.php");
mysqli_close($cnn);
?>
