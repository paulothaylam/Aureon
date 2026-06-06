<?php
    require_once "../scripts/php/dataConnection.php";
    session_start(); // Guarda as informacoes do usuario no servidor

    // Verificou se o email e a senha existem
    if (isset($_POST['email']) || isset($_POST['senha']))
    {
        // Filtra as variaveis para casos de sql injection
        $email = $conn->real_escape_string($_POST['email']);
        $senha = $conn->real_escape_string($_POST['senha']);

        // Aplicando o requerimento do mysql para achar a conta
        $sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
        $result = $conn->query($sql) or die("Falha na execução do codigo sql");

        // Verifica se o resultado deu 1 (so um login existe)
        // Dps ele coloca os informações na session
        if ($result->num_rows == 1){
            $user = $result->fetch_assoc();

            $_SESSION['id'] = $user['id_usuario'];
            $_SESSION['user'] = $user['nome'];
        }
        else {
            echo "Falha em logar";
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Home - Aureon</title>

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
        <!-- #region 
        -- BARRA DE NAVEGAÇÃO (nav) --
        Toda barra de navegação fica nessa tag -->
        <nav class="navbar navbar-expand-lg">        
            <div class="container-fluid">

                <a class="navbar-brand text-font-aureon-logo" href="home.php">Aureon</a>
                <button class="navbar-toggler border-white text-aureon" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-3"></i>  
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    
                    <ul class="navbar-nav mx-auto text-primary">
                        <li class="nav-item hvr-underline-from-center" aria-current="page">
                            <a class="nav-link text-white" href="exploreCourse.php">Explorar Cursos</a>
                        </li>
                        <li class="nav-item hvr-underline-from-center" aria-current="page">
                            <a class="nav-link text-white" href="#">Minhas Habilidades</a>
                        </li>
                        <li class="nav-item hvr-underline-from-center" aria-current="page">
                            <a class="nav-link text-white" href="community.php">Comunidade</a>
                        </li>
                        <li class="nav-item hvr-underline-from-center" aria-current="page">
                            <a class="nav-link text-white" href="#">Como Funciona</a>
                        </li>
                    </ul>

                    <form class="d-flex ">
                        <?php if(isset($_SESSION['id'])): ?>
                            <span class="me-2"> Olá <?= $_SESSION['user'] ?></span>
                            <a class="btn btn-outline-secondary me-2" id="btn-register" href="../scripts/php/logout.php">Sair</a>
                        <?php else: ?>
                            <a class="btn btn-outline-secondary me-2" id="btn-login" href="account.php">Entrar</a>
                            <a class="btn btn-outline-secondary me-2" id="btn-register" href="account.php">Criar Conta</a>
                        <?php endif ?>
                    </form>
                </div>

            </div>
            
        </nav>
        <!-- #endregion -->
        
        <!-- #region 
        -- TAG PRINCIPAL (main) -- 
        Para armazenar as informações mais importantes -->
        <main>
            <!-- #region Texto de boas vindas -->
            <section class="container-fluid text-font-aureon-logo text-center py-4 pb-5 d-flex flex-column lh-1" id="welcome-text">                
                <div> <p class="fs-5 my-0"> Seja bem vindo(a) ao </p> </div>
                <div 
                    id="home-welcome-logo" 
                    class="d-flex justify-content-center align-items-center"> 
                    <p class="my-0 py-0"> Aureon </p> 
                </div>
                <div> <p class="fs-5 my-0"> Descubra caminhos que você não sabia que existiam </p> </div>
            </section>
            <!-- #endregion -->

            <!-- #region Botoes de home -->
            <section class="container-fluid d-flex justify-content-center flex-wrap pb-5 gap-3" id="home-btns">
                <button class="hvr-grow-shadow btn card-style-aureon d-flex flex-column justify-content-center" type="button">
                    <i class="bi bi-braces display-5 home-btn-icons"></i>
                    <p class="fs-6 text-white"> Programação Criativa </p>
                </button>

                <button class="hvr-grow-shadow btn card-style-aureon d-flex flex-column justify-content-center" type="button">
                    <i class="bi bi-hand-index-thumb display-5 home-btn-icons"></i>
                    <p class="fs-6 text-white pt-1">Design de Interface</p>
                </button>

                <button class="hvr-grow-shadow btn card-style-aureon d-flex flex-column justify-content-center" type="button">
                    <i class="bi bi-stars display-5 home-btn-icons"></i>
                    <p class="fs-6 text-white pt-1"> Arte Generativa </p>
                </button>

                <button class="hvr-grow-shadow btn card-style-aureon d-flex flex-column justify-content-center" type="button">
                    <i class="bi bi-camera-reels display-5 home-btn-icons"></i>
                    <p class="fs-6 text-white pt-1"> Edição de Vídeo </p>
                </button>
            </section>
            <!-- #endregion -->

            <!-- #region Cursos em destaque -->
            <section id="featured-cards" class="container pb-5">
                <div id="featured-cards-header" class="container-fluid d-flex justify-content-between align-items-center">
                    <p class="fs-2 text-font-aureon-logo"> Cursos em destaque <span class="bi bi-stars"></span> </p>

                    <div id="featured-cards-header-buttons">
                        <a class="btn btn-featured-cards bi bi-caret-left-fill featured-cards-arrows" id="featured-cards-left-arrow"></a>
                        <a class="btn btn-featured-cards bi bi-caret-right-fill featured-cards-arrows" id="featured-cards-right-arrow"></a>
                    </div>
                </div>

                <div id="featured-cards-body" class="container d-flex px-3 pb-3 pt-1 gap-4">
                
                </div>
            </section>
            <!-- #endregion  -->
        </main>
        <!-- #endregion -->
        
        <!-- #region 
        -- RODAPE (footer) --
        Onde fica as informações extras do website -->
        <footer class="d-flex flex-wrap justify-content-between align-items-center py-3">
            <ul class="nav col-md-4 mb-0 list-unstyled d-flex">
                <li class="nav-item hvr-underline-from-center">
                    <a href="" class="nav-link px-2 text-white"> Sobre nós </a>
                </li>
                <li class="nav-item hvr-underline-from-center">
                    <a href="" class="nav-link px-2 text-white"> Termos de Serviço </a>
                </li>
            </ul>   

            <a href="home" class="  
                col-md-4 mb-3 mb-md-0 me-md-auto
                d-flex align-items-center justify-content-center text-decoration-none text-font-aureon-logo">
                Aureon
            </a>

            <ul class="nav fs-4 justify-content-end list-unstyled d-flex col-md-4">
                <li class="ms-3"> <a href="" class="bi bi-instagram"></a> </li>
                <li class="ms-3"> <a href="" class="bi bi-facebook"></a> </li>
                <li class="ms-3"> <a href="" class="bi bi-youtube"></a> </li>
            </ul>
        </footer>
        <!-- #endregion -->

        <!-- #region Widget de chat MVP (FAQ) -->
        <div id="aureon-chat-root" class="aureon-chat-root">
            <button type="button" id="aureon-chat-toggle" class="aureon-chat-toggle" aria-expanded="false" aria-controls="aureon-chat-panel">
                <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
                <span class="visually-hidden">Abrir assistente Aureon</span>
            </button>
            
            <div id="aureon-chat-panel" class="aureon-chat-panel" hidden role="dialog" aria-modal="true" aria-labelledby="aureon-chat-title">
                <div class="aureon-chat-panel-header">
                    <h2 id="aureon-chat-title" class="aureon-chat-panel-title">Lyra</h2>
                    <button type="button" id="aureon-chat-close" class="aureon-chat-close" aria-label="Fechar chat">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
                <div id="aureon-chat-messages" class="aureon-chat-messages" role="log" aria-live="polite" aria-relevant="additions"></div>
                <form id="aureon-chat-form" class="aureon-chat-form">
                    <label for="aureon-chat-input" class="visually-hidden">Sua mensagem</label>
                    <input type="text" id="aureon-chat-input" class="aureon-chat-input" autocomplete="off" placeholder="Escreva sua pergunta…" maxlength="500">
                    <button type="submit" class="aureon-chat-send">Enviar</button>
                </form>
            </div>
        </div>
        <!-- #endregion -->

        <!-- #region
        -- SCRIPTS DO JS -- 
        Carregado somente quando a pagina inteira for carregada -->
        <script defer src="../scripts/js/featuredCards.js" ></script>
        <!-- <script defer src="/src/scripts/js/chatbot.js"></script> -->
        <!-- #endregion -->
    </body>
</html>