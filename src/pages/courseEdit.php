<?php
    require_once "../scripts/php/dataConnection.php";
    session_start();

    if (!isset($_GET["curso_id"])){
        die("Falha");
    }

    $curso_id = $_GET["curso_id"];
    $sql_cursos = "SELECT titulo,descricao,preco,nivel,banner_url FROM cursos WHERE id_curso=$curso_id";
    $cursos = $conn->query($sql_cursos) or die("Falha na execução do codigo sql");

    if ($cursos->num_rows != 1) die("Falha");
    $curso = $cursos->fetch_assoc();

    $cursosCatList = [];
    $sql_cursoCat = "SELECT * FROM cursos_categorias WHERE fk_id_cursos=$curso_id";
    $cursosCat = $conn->query($sql_cursoCat) or die("Falha na execução do codigo sql");
    if ($cursosCat->num_rows < 1) die("Erro");

    while ($cursoCat = $cursosCat->fetch_assoc()){
        if ($curso_id == $cursoCat['fk_id_cursos']) 
            $cursosCatList[] = $cursoCat['fk_id_categoria'];

    }
                                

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
            
            <form action=<?="../scripts/php/editCourse.php?curso_id=$curso_id"  ?> class="card" id="course-creation"  style="height: 100%;" method="post">
                <label for="title" class="form-label">Titulo do curso</label>
                <input type="text" class="form-control" name="titulo" id="title" value='<?= $curso['titulo'] ?>' required>

                <label for="desc">Descrição</label>
                <textarea name="desc" id="desc" rows="3" style="resize: none;" required><?= $curso['descricao'] ?></textarea>

                <label for="price">Preço</label>
                <input type="number" name="price" id="price" value='<?= $curso['preco'] ?>' required>

                <label for="url" class="form-label">Url imagem</label>
                <input type="text" class="form-control" name="url_banner" value='<?= $curso['banner_url'] ?>' id="title">

                <label for="nivel">Nivel</label>
                <select name="nivel" id="nivel">
                    <option value="iniciante" <?= ($curso['nivel'] == 'iniciante') ? 'selected' : '' ?>>Iniciante</option>
                    <option value="intermediario" <?= ($curso['nivel'] == 'intermediario') ? 'selected' : '' ?>>Intermediario</option>
                    <option value="avancado" <?= ($curso['nivel'] == 'avancado') ? 'selected' : '' ?>>Avançado</option>
                </select>

                <p>Categoria</p>
                <div>
                    <?php
                        if ($categorias->num_rows >= 1){
                            while($categoria = $categorias->fetch_assoc()){
                                $cat_id = 'check-'.$categoria['id_categoria'];
                                $nome = $categoria['nome'];
                                $checked = in_array($categoria['id_categoria'], $cursosCatList, true) ? 'checked' : '';
                                echo "
                                    <div class=''>
                                    <input type='checkbox' name='$cat_id' class='form-check-input' id='$nome' $checked>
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