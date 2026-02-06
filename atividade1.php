<form action="" method="post">
<input type="text" name="x">Digite um número:</input> <br><br>
<input type="submit" value="CALCULAR">
</form>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $x = $_POST["x"];
    $contador = 1;

    do {
        $resultado = $x * $contador;
        echo $x . " x " . $contador . " = " . $resultado . "<br>";
        $contador++;
    } while ($contador <= 10);

}
?>