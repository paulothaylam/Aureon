<?php
    require_once "../scripts/php/dataConnection.php";
    session_start(); 

    // #region == Procura o tipo do meu usuario (aluno, professor ou admin) ==
    // Null é pra caso o usuario entre sem login ele pode explorar os cursos tranquilamente
    $tipo = null; 
    $professor_id = null;
    if (isset($_SESSION['id'])){ 
        // Verificando se eu ja estou logado pegando o id da minha sessao
        $user_id = $_SESSION['id'];
        $sql_user = "SELECT tipo, p.id_professor id_professor FROM professores p
        RIGHT JOIN usuarios u ON $user_id=p.fk_usuario_id
        WHERE id_usuario=$user_id";
        $tipo_query = $conn->query($sql_user) or die("Não foi possivel encontrar o usuario no banco");
        
        if ($tipo_query->num_rows == 1) {
            $result = $tipo_query->fetch_assoc();

            $tipo = $result['tipo'];
            $professor_id = $result['id_professor'];
        }
    }
    // #endregion
    

    // #region == Pegando os cursos usando a filtragem extensa ==
    // A pagina é recarregada quando o formulario é preenchido para filtrar os cursos

    // Verificação dentro da variavel para saber se eu filtrei o nome do meu curso
    $curso_nome = isset($_GET['curso']) ? $_GET['curso'] : '';
    $filter_checks = []; // Carrega todos os ids de cada filtro
    $filter_concated = ''; // Concatena os ids de uma forma q o sql consiga ler

    // #region == Filtros de categoria ==
    // Usa o metodo get usando o suffixo 'check-' para pegar somente as checkbox de filtro
    // e registralas em uma array
    foreach ($_GET as $prop => $val)
    {
        // Verifica se minha string começa com 'check-' para logo em seguida tirar esse msm string
        // ficando so com o id da minha categoria
        if (str_starts_with($prop, 'check-'))
        {
            // Adiciona no array a id e converte ele para inteiro para nao ter erro
            $filter_checks[] = (int)str_replace('check-', '', $prop);
        }
    }
    

    // Verifica se eu apliquei algum filtro, se nao ignora essa parte
    if (count($filter_checks) > 0){ 
        // Junta todas as arrays em uma string e usa o separador virgula para ajudar o sql
        $ids_concatenados = implode(', ', $filter_checks);
        $filter_concated = "AND cc.fk_id_categoria IN ($ids_concatenados)";
    }

    // Usando o query do sql para pegar todas as categorias
    $sql_categoria = "SELECT * FROM categoria";
    $categorias = $conn->query($sql_categoria) or die("Falha na execução do codigo sql");
    // #endregion


    // #region Query complexa para filtragem de cursos
    $sql_cursos = "SELECT titulo, p.nome professor, pr.id_professor id_professor,
    -- Pegando o coisas que so vao aparecer no modal
    descricao, preco, nivel,
    -- Primeira linha pega o titulo do curso, e nome do professor
    ROUND(COALESCE(AVG(av.nota), 0), 2) media_notas, -- Faz uma media de todas as notas dos alunos
    banner_url, p.url_foto prof_pfp, c.id_curso id_curso -- Pega o url do baner, e a foto do professor
    FROM cursos c -- Referencia a tabela cursos
    -- Faz um JOIN para conectar a tabela de cursos com o do professor
    INNER JOIN professores pr ON c.fk_professor_id=pr.id_professor 
    -- Faz um LEFT JOIN conectando a tabela de usuarios com a de professores, so pra pegar o nome do professor
    LEFT JOIN usuarios p ON p.id_usuario=pr.fk_usuario_id
    -- Faz um LEFT JOIN conectando as avaliações dos alunos com o curso
    LEFT JOIN avaliacoes av ON av.fk_id_curso=c.id_curso
    -- Faz um INNER JOIN para aplicar os filtros
    INNER JOIN cursos_categorias cc ON c.id_curso=cc.fk_id_cursos $filter_concated
    -- Condicional para pegar caso vc escreva o nome do curso
    WHERE titulo LIKE '%$curso_nome%'
    -- Grupamento para a contagem da media de avaliaçoes do curso seja feita de forma certa
    GROUP BY c.id_curso, p.nome, p.url_foto
    -- LIMIT 10 -- Limite de 10 items, somente para teste
    ;";
    // #endregion

    // #endregion


    $cursos = $conn->query($sql_cursos) or die("Falha em procurar os cursos");
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Aureon</title>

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
        <main class="d-flex align-items-center">
            <form action="" class="container card p-3" method="get">
                <div class="d-flex">
                    <input style="width: 100%;" type="text" name="curso" id="nome_curso" placeholder="Insira aq o nome do curso" value=<?= $curso_nome ?> >
                    <?php if($tipo == 'admin' || $tipo == 'professor'): ?>
                    <a style="width: 15%; font-size: 0.9rem;" href="courseCreation.php" class="btn">Criar Curso</a>
                    <?php endif ?>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Filtrar
                        </button>

                        <ul class="dropdown-menu">
                            <?php
                                if ($categorias->num_rows >= 1){
                                    while($categoria = $categorias->fetch_assoc()){
                                        $cat_id = 'check-'.$categoria['id_categoria'];
                                        $nome = $categoria['nome'];
                                        $checked = isset($_GET[$cat_id]) ? 'checked' : '';
                                        
                                        echo "
                                            <li>
                                            <input type='checkbox' name='$cat_id' class='form-check-input' id='$nome' $checked >
                                            <label for='$nome' class='form-check-label px-1' >$nome</label>
                                            </li>
                                        ";
                                    }
                                }
                            ?>
                        </ul>
                    </div>
                </div>


                <div class="d-flex pt-3 flex-wrap" id="featured-cards">
                    <div class="d-flex flex-wrap px-3 gap-1" id="featured-cards-body" style='width:100%'>
                    <?php 
                    if ($cursos->num_rows >= 1){
                        while($curso = $cursos->fetch_assoc()){
                            $titulo = $curso['titulo'];
                            $professor = $curso['professor'];
                            $prof_pfp = $curso['prof_pfp'];
                            $banner_url = $curso['banner_url'];
                            $star_media = $curso['media_notas'];

                            $descricao = $curso['descricao'];
                            $preco = $curso['preco'];
                            $nivel = $curso['nivel'];
                            $cursoProfId = $curso["id_professor"];
                            $donoDoCurso = ($professor_id == $cursoProfId || $tipo == 'admin') ? 'on' : 'off';

                            $id_curso = $curso["id_curso"];
                            $curso_dono = isset($professor_id) && $curso['id_professor'] == $professor_id;
                            $display = ($curso_dono || $tipo == 'admin') ? 'none' : 'none';

                            echo "
                                <div 
                                class='btn card btn btn-featured-card buttons-modal card-style-aureon'
                                type='button'
                                data-bs-toggle='modal' data-bs-target='#modal-course'

                                data-curso-dono='$donoDoCurso'
                                data-prof-id='$professor_id'
                                data-curso-id='$id_curso'
                                data-curso-titulo='$titulo'
                                data-curso-professor='$professor'
                                data-curso-id='$id_curso'
                                data-curso-nivel='$nivel'
                                data-curso-banner='$banner_url'
                                data-curso-descr='$descricao'
                                data-curso-preco='$preco'

                                style='width:20%'>

                                    <img src='$banner_url' 
                                        class='btn-featured-card-thumb card-img-top mt-2 rounded'>
                                    
                                    <div class='card-body text-white d-flex px-2 py-0 flex-column justify-content-between'>
                                        <span class'card-title fs-6 line-clamp-card-2 text-start'>$titulo</span>
                                        <div class='d-$display gap-2 mx-auto h-50' >
                                            <a class='btn bi bi-pencil text-white my-auto' style='font-size: .5rem;'> Editar</a>
                                            <a class='btn bi bi-trash text-white my-auto' style='font-size: .5rem;' href='../scripts/php/deleteCourse.php?curso_id=$id_curso'> Deletar</a>
                                        </div>
                                        
                                        <div class='btn-featured-card-bottom pb-2 d-flex justify-content-between'>
                                            <a 
                                                class='d-flex gap-1 align-items-center justify-content-center text-decoration-none'> 
                                                <img 
                                                    src='$prof_pfp'
                                                    class='my-0 py-0 rounded-pill img-fluid featured-card-prof-icon'>
                                                
                                                <p class='text-white py-0 my-0'>$professor</p>
                                            </a>

                                            <p class='py-0 my-0'>
                                                $star_media
                                                <span class='bi bi-star-fill'></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            ";


                        }
                    }
                    ?>
                         
                    </div>
                </div>
    
                <button type="submit" class="btn comm-respond-button mx-auto px-4 my-2">Filtrar</button>
            </form>
        </main>

        <div class="modal fade" id="modal-course">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modal-curso-title">Curso titulo</h1>
                        <button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex flex-column gap-2">
                        <img src="" alt="" id="modal-curso-banner" class="rounded mx-auto w-50">
                        <span id="modal-curso-desc" class="fs-6"> Curso tal tal </span>
                        <span> Nivel: <span id="modal-curso-nivel"></span> </span>
                        <span class="fs-4"> Preço: <span id="modal-curso-price">1.50</span> </span>
                    </div>
                    <div class="modal-footer" id="buttons-course">
                        <button type="button" class="btn btn-info" data-bs-dismiss="modal" id="course-button-edit">
                            
                        </button>
                        
                        <button type="button" class="btn btn-danger" id="course-button-delete" data-bs-dismiss="modal">
                        
                        </button>
                        
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="course-button-close">Inscreva-se!</button>
                    </div>
                </div>
            </div>
        </div>

        <script src="../scripts/js/courseModal.js"></script>
    </body>
</html>