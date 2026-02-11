<form action="" method="post">
    Digite um número:<br><br>
    <input type="text" name="x"><br><br>
    <input type="submit" value="CALCULAR FATORIAL">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $x = (int) $_POST["x"];
    $fatorial = 1;
    $i = $x;

    if ($x < 0) {
        echo "Fatorial não definido para números negativos.";
    } else {
        do {
            if ($i > 0) {
                $fatorial *= $i;
                $i--;
            }
        } while ($i > 0);

        echo "O fatorial de $x é: $fatorial";
    }
}
?>
