<?php 
$conn = new mysqli("localhost", "root", "", "pokedex");

$id = $_GET['id'];

$sql = "DELETE FROM pokemon WHERE id = $id";

$conn->query($sql);


?>
<script>
    location.href = 'pokedex.php'
</script>