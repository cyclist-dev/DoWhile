<form action="" method="post">
<input type="text" name="x">Digite um número:</input> <br><br>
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