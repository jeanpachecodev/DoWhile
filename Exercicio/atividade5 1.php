<form action="" method="post">
    Digite um número:<br><br>
    <input type="text" name="x"><br><br>
    <input type="submit" value="GERAR FIBONACCI">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $x = (int) $_POST["x"];

    if ($x <= 0) {
        echo "Digite um número maior que zero.";
    } else {

        $a = 0;
        $b = 1;
        $i = 1;

        echo "Os primeiros $x termos da sequência de Fibonacci são:<br>";

        do {
            echo $a . " ";

            $proximo = $a + $b;
            $a = $b;
            $b = $proximo;

            $i++;
        } while ($i <= $x);
    }
}
?>
