<?php
    // require_once "./src/scripts/php/dataConnection.php";

    //$sql = "";
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Community - Aureon</title>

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
        <!-- #region -- BARRA DE NAVEGAÇÃO (nav) --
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
                            <a class="nav-link text-white" href="#">Explorar Cursos</a>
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
                            <a class="btn btn-outline-secondary me-2" id="btn-login" href="account/login.php">Entrar</a>
                            <a class="btn btn-outline-secondary me-2" id="btn-register" href="account/register.php">Criar Conta</a>
                    </form>
                </div>

            </div>

        </nav>
        <!-- #endregion -->

        <main>
            <p class="text-center text-font-aureon-logo">Bem vindo à Comunidade Aureon - Espaço Colaborativo</p>
            
            <section id="comm-main-sect" class="container my-5 p-0 gap-2">

                <section id="comm-left-main-sect">
                    <header class="container comm-container-question p-4 mb-4">
                        <p class="fs-5">Nova pergunta</p>
                        <div class="container d-flex justify-content-between gap-1 px-1" id="container-input-main">
                            <input type="text" placeholder="Faça sua pergunta aqui..." name="" id="question-input" class="px-3 btn-comm">
                            <button type="submit" class="btn comm-respond-button px-4">Postar</button>
                        </div>
                    </header>

                    <section class="mb-3">
                        <p class="fs-5 p-0 mb-1"> Perguntas organizadas por áreas do conhecimento </p>
                        <div class="container-sm d-flex gap-3 flex-wrap" id="container-filter-comm">
                            <button class="btn btn-comm px-2 py-1">Programação Criativa</button>
                            <button class="btn btn-comm px-2 py-1">Desing de Interface</button>
                            <button class="btn btn-comm px-2 py-1">Arte Generativa</button>
                            <button class="btn btn-comm px-2 py-1">Edição de Video</button>
                            <button class="btn btn-comm px-2 py-1">Filtrar por Área</button>
                        </div>
                    </section>

                    <section>
                        <div class="container comm-comentary gap-1">
                            <div class="question-card-prof-icon flex-shrink-0 my-2">
                                <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                            </div>
                            <div class="card comm-container-question px-4 py-3 card-questions">
                                <div class="d-flex justify-content-between comm-top-card"> 
                                    <p> Ana </p> 
                                    <div class="d-flex gap-1"> 
                                        <i class="bi bi-star-fill"></i>
                                        <p> 4.5 </p>
                                    </div>
                                </div>
                                
                                <p> Duvida sobre Python decoradores?</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-comm">Programação Criativa</button>
                                    <div class="d-flex gap-3 pt-3">
                                        <p> X respostas </p>
                                        <p> | </p>
                                        <div class="d-flex gap-1 "> 
                                            <i class="bi bi-heart-fill"></i>
                                            <p> 4.5 </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-comm"> Ver resposta </button>
                                    <button class="btn btn-comm"> Responder </button>
                                </div>
                            </div>
                        </div>
                        <div class="container comm-comentary gap-1">
                            <div class="question-card-prof-icon flex-shrink-0 my-2">
                                <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                            </div>
                            <div class="card comm-container-question px-4 py-3 card-questions">
                                <div class="d-flex justify-content-between comm-top-card"> 
                                    <p> Ana </p> 
                                    <div class="d-flex gap-1"> 
                                        <i class="bi bi-star-fill"></i>
                                        <p> 4.5 </p>
                                    </div>
                                </div>
                                
                                <p> Duvida sobre Python decoradores?</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-comm">Programação Criativa</button>
                                    <div class="d-flex gap-3 pt-3">
                                        <p> X respostas </p>
                                        <p> | </p>
                                        <div class="d-flex gap-1 "> 
                                            <i class="bi bi-heart-fill"></i>
                                            <p> 4.5 </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-comm"> Ver resposta </button>
                                    <button class="btn btn-comm"> Responder </button>
                                </div>
                            </div>
                        </div>
                        <div class="container comm-comentary gap-1">
                            <div class="question-card-prof-icon flex-shrink-0 my-2">
                                <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                            </div>
                            <div class="card comm-container-question px-4 py-3 card-questions">
                                <div class="d-flex justify-content-between comm-top-card"> 
                                    <p> Ana </p> 
                                    <div class="d-flex gap-1"> 
                                        <i class="bi bi-star-fill"></i>
                                        <p> 4.5 </p>
                                    </div>
                                </div>
                                
                                <p> Duvida sobre Python decoradores?</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-comm">Programação Criativa</button>
                                    <div class="d-flex gap-3 pt-3">
                                        <p> X respostas </p>
                                        <p> | </p>
                                        <div class="d-flex gap-1 "> 
                                            <i class="bi bi-heart-fill"></i>
                                            <p> 4.5 </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-comm"> Ver resposta </button>
                                    <button class="btn btn-comm"> Responder </button>
                                </div>
                            </div>
                        </div>
                    </section>
                </section>

                <section id="comm-right-main-sect" class="card container-fluid btn-comm">

                    <section>
                        <p class="fs-5">Membros ativos</p>
                        <div id="comm-active-members-list">
                                <div class="question-card-prof-icon">
                                    <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                                </div>
                                <div class="question-card-prof-icon">
                                    <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                                </div>
                                <div class="question-card-prof-icon">
                                    <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                                </div>
                                <div class="question-card-prof-icon">
                                    <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                                </div>
                        </div>
                    </section>

                    <section>
                        <p class="fs-5"> Top Contribuidores </p>
                        <div id="comm-top-contributors-list">
                            <div class="d-flex gap-2 my-auto">
                                <div class="question-card-prof-icon flex-shrink-0">
                                    <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                                    
                                </div>
                                <div>
                                    <p> 
                                        João <br>
                                        UI/UX <br>
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex gap-2 my-auto">
                                <div class="question-card-prof-icon flex-shrink-0">
                                    <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                                    
                                </div>
                                <div>
                                    <p> 
                                        Ana <br>
                                        Mestre Python <br>
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex gap-2 my-auto">
                                <div class="question-card-prof-icon flex-shrink-0">
                                    <img class="rounded-pill img-fluid" src="https://res.cloudinary.com/dizaldd1w/image/upload/f_auto,q_auto/img-2026-05-30-21-14-40_gds2dk" alt="FOTO">
                                    
                                </div>
                                <div>
                                    <p> 
                                        Maria <br>
                                        Expert UI/UX <br>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                    

                    <section>
                        <p class="fs-5"> Ultimas duvidas </p>
                        <div id="comm-last-questions-list">
                            <p class="line-clamp-card-1">Aprenda Python com decoração</p>
                            <p class="line-clamp-card-1">Aprenda Python com edição de video</p>
                            <p class="line-clamp-card-1">Aprenda Python com edição de video</p>
                        </div>
                    </section>

                    <section>
                        <!-- <p class="fs-5"> Àreas com Mais atividade </p> -->
                        </div>
                    </section>
                </section>

            </section>
 
            
        </main>

                <!-- #region 
        -- RODAPE (footer) --
        Onde fica as informações extras do website -->
        <footer class="d-flex flex-wrap justify-content-between align-items-center py-3">
            <ul class="nav col-md-4 mb-0 list-unstyled d-flex">
                <li class="nav-item">
                    <a href="" class="nav-link px-2 text-white"> Sobre nós </a>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link px-2 text-white"> Termos de Serviço </a>
                </li>
            </ul>   

            <a href="home.php" class="  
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
    </body>
</html>