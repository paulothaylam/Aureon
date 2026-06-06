<?php
    require_once "dataConnection.php";    
    // #region == Procura o tipo do meu usuario (aluno, professor ou admin) ==
    
    if (isset($_GET["curso_id"]) )
    {
        $filter_prof = "AND fk_professor_id=$professor_id";
        $curso_id = $_GET["curso_id"];

        $delete_cat_sql = "DELETE FROM cursos_categorias 
        WHERE fk_id_cursos=$curso_id;";

        $delete_curso_sql = "DELETE FROM cursos
        WHERE id_curso=$curso_id;";

        $query_cat = $conn->query($delete_cat_sql);
        $query_curso = $conn->query($delete_curso_sql);

        
    }
    header("Location: ../../pages/exploreCourse.php");
    exit();
?>