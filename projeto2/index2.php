<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Página Inicial</title>
<style>
    body{
        background: #e1ddddff;
        font-family: Helvetica;
    }
    h2 {color: rgba(175, 10, 70, 1);
    }
    input, textarea {
        width: 40%;
        height: 20px;
        margin: 5px;
    }
</style>
</head>
<body>
<h2>Login simples</h2>
<form method="POST" action="login2.php">
Usuário: <input type="text" name="usuario"><br>
Senha: <input type="password" name="senha"><br>
<select name="tema">
<option value="claro">Claro</option>
<option value="escuro">Escuro</option>
</select><br>
<input type="submit" value="Entrar">
</form>
</body>
</html>