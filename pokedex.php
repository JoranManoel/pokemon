<?php
    $conn = new mysqli("localhost", "root", "", "pokedex");

    $select = "select * from pokemon";
    $result = $conn->query($select);
?>
<html lang="pt-br">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="shortcut icon" href="assets/favicon-16x16.png" type="image/x-icon">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokedex</title>
</head>

<body class="container py-4">

    <div class="row g-3">
        <?php
        while ($pokemon = $result->fetch_object()) {
            echo "
            <div class='col-md-2'>
                <div class='card h-100 text-center bg-dark'>
                    <div class='h-100 card-img-top d-flex align-items-center justify-content-center bg-danger p-3'>
                        <img src='' class='poke-img'>
                    </div>
                    <div class='text-light'>⚪</div>
                    <div class='card-body bg-light'>
                        <h5 class='card-title nome'>$pokemon->nome</h5>
                        <p class='card-text'>Você capturou um do tipo: $pokemon->tipo </p>
                        <a href='#' class='btn btn-warning'>Editar</a>
                        <a href='apagar.php?id=$pokemon->id' class='btn btn-danger'>soltar</a>
                    </div>
                </div>
            </div>";
        }
        ?>
    </div>

    <a class="btn btn-outline-secondary mt-3" href="index.html" >⤶ voltar</a>

</body>
<script src="js/api.js"></script>
</html>
