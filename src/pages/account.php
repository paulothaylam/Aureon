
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
            <form action="home.php" class="container card p-3" style="width: 75%;" method="post">
                    <label class="form-label fs-4" for="insert-email">Email</label>
                    <input class="form-control" type="text" name="email" id="insert-email" placeholder="name@example.com">
                    <br>
                    <label for="insert-pass" class="form-label fs-4">Senha</label>
                    <input class="form-control" type="password" name="senha" id="insert-pass">
                    <br>
                    <button type="submit" class="btn comm-respond-button px-4">Enviar</button>
            </form>
        </main>

    </body>
</html>