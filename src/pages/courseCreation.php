<?php
    require_once "../scripts/php/dataConnection.php";
    session_start();

    // Pegando as categorias do banco de dados 
    $sql_categoria = "SELECT * FROM categoria";
    $categorias = $conn->query($sql_categoria) or die("Falha na execução do codigo sql");
?>

<!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Criação de curso - Aureon</title>

        <!-- Bootstrap -->
        <script 
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" 
            crossorigin="anonymous">
        </script>
        
        <!-- CSS -->
        <link href="../styles/main.css" rel="stylesheet">
    </head>
    <body>
        <main>
            <form action="../scripts/php/createCourse.php" class="card" id="course-creation"  style="height: 100%;" method="post">
                <label for="title" class="form-label">Titulo do curso</label>
                <input type="text" class="form-control" name="titulo" id="title" required>

                <label for="desc">Descrição</label>
                <textarea name="desc" id="desc" rows="3" style="resize: none;" required></textarea>

                <label for="price">Preço</label>
                <input type="number" name="price" id="price" required>

                <label for="url" class="form-label">Url imagem</label>
                <input type="text" class="form-control" name="url_banner" id="title">

                <label for="nivel">Nivel</label>
                <select name="nivel" id="nivel" >
                    <option value="iniciante">Iniciante</option>
                    <option value="intermediario">Intermediario</option>
                    <option value="avancado">Avançado</option>
                </select>

                <p>Categoria</p>
                <div>
                    <?php
                        if ($categorias->num_rows >= 1){
                            while($categoria = $categorias->fetch_assoc()){
                                $cat_id = 'check-'.$categoria['id_categoria'];
                                $nome = $categoria['nome'];
                                
                                echo "
                                    <div class=''>
                                    <input type='checkbox' name='$cat_id' class='form-check-input' id='$nome'>
                                    <label for='$nome' class='form-check-label px-1' >$nome</label>
                                    </div>
                                ";
                            }
                        }
                    ?>
                </div>


                <button type="submit" class="btn">Enviar Curso</button>
            </form>
        </main>


        <script src="../scripts/courseValidation.js"></script>
    </body>
</html>