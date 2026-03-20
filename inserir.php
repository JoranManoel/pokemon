<?php 
$conn = new mysqli("localhost", "root", "", "pokedex");

$nome = $_GET['nome'];
$tipo = $_GET['tipo'];



$insert = "INSERT INTO pokemon VALUES('','$nome','$tipo')";

$conn->query($insert);


?>
<script>
    location.href = 'index.html'
</script>