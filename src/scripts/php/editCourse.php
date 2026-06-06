<?php
    require_once "dataConnection.php";
    session_start();

    // O php pega os valores que voce colocou no formulario bem nesse if
    // Mas antes ele verifiaca variaveis basicas como se existe titulo no meu curso e
    // se eu estou logado em minha conta
    if (isset($_POST['titulo']) && isset($_SESSION['id']) && isset($_GET['curso_id'])){
        $title = $_POST['titulo']; // Pegando o titulo que coloquei no input
        $url = $_POST['url_banner']; // Url da imagem do curso
        $descricao = $_POST['desc']; // Descrição do curso
        $preco = $_POST['price']; // Preço do curso
        $nivel = $_POST['nivel']; // Nivel do curso
        $user_id = $_SESSION['id']; // Id do meu usuario
        $id_curso = $_GET['curso_id'];

        // #region == Pegar o id do professor pelo id do usuario ==
        // Na tabela de curso oq identifica o professor é a colunaa fk_id_professor
        // e ela somente fica na tabela professores onde tambem fica a coluna id_usuario
        $sql_prof = "SELECT id_professor FROM professores WHERE fk_usuario_id=$user_id";
        $query_prof = $conn->query($sql_prof);
        $prof_obj = $query_prof->fetch_assoc();
        $prof = $prof_obj['id_professor'];
        // #endregion



        // #region == Usando insert para criar a minha fileira == 
        $sql_insert_curso = "UPDATE cursos 
        SET titulo='$title', 
            banner_url='$url', 
            nivel='$nivel', 
            preco=$preco, 
            descricao='$descricao'
        WHERE id_curso=$id_curso";
        $new_curso = $conn->query($sql_insert_curso);
        // #endregion

        // #region == Criando a tabela de categorias para facilitar a filtragem ==
        $sql_delete_categoria = "DELETE FROM cursos_categorias
        WHERE fk_id_cursos=$id_curso";
        $conn->query($sql_delete_categoria) or die($conn->error);

        foreach ($_POST as $prop => $val)
        {
            if (str_starts_with($prop, 'check-'))
            {
                $filter_id = (int)str_replace('check-', '', $prop);
                $sql_insert_categoria = "INSERT INTO cursos_categorias (fk_id_cursos, fk_id_categoria)
                VALUES($id_curso,$filter_id)";

                $conn->query($sql_insert_categoria) or die($conn->error);
            }
        }
        // #endregion

        
        // O php faz voce voltar para a pagina de cursos para ver o curso novo que criou
        header("Location: ../../pages/exploreCourse.php");
        exit();
    }
?>
