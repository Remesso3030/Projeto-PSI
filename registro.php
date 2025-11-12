<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Utilizador</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Registar-se</h2>
                <p>Inscreva-se no nosso site!</p>
            </div>
            
            <!-- Formulário que envia para inserir.php -->
            <form class="login-form" id="registerForm" action="inserir.php" method="POST">
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="nomecompleto" name="nomecompleto" required maxlength="80">
                        <label for="nomecompleto">Nome Completo</label>
                        <span class="focus-border"></span>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="username" name="username" required maxlength="30">
                        <label for="username">Nome de Utilizador</label>
                        <span class="focus-border"></span>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper password-wrapper">
                        <input type="text" id="password" name="password" required maxlength="15">
                        <label for="password">Password</label>
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <span class="eye-icon"></span>
                        </button>
                        <span class="focus-border"></span>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="morada" name="morada" required maxlength="100">
                        <label for="morada">Morada</label>
                        <span class="focus-border"></span>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="datadenasciomento" name="datadenasciomento" required maxlength="20">
                        <label for="datadenasciomento">Data de Nascimento</label>
                        <span class="focus-border"></span>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" required maxlength="50">
                        <label for="email">Email</label>
                        <span class="focus-border"></span>
                    </div>
                </div> 
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="telefone" id="telefone" name="telefone" required maxlength="30">
                        <label for="telefone">Telefone</label>
                        <span class="focus-border"></span>
                    </div>
                </div>                            
                <button type="submit" class="login-btn btn">
                    <span class="btn-text">Submeter</span>
                    <span class="btn-loader"></span>
                </button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>