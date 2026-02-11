<form action="" method="post">
    Digite um número:<br><br>
    <input type="text" name="x"><br><br>
<input type="submit" value="CONTAR">
</form>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $x = $_POST["x"];
    $contador = 1;

    do {
    echo $contador."<br>";
    $contador++;
    } 
    
    while ($contador <= $x);
}
?>
