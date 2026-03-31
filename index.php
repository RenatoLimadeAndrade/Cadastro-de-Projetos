<?php
	include ("autenticacao/conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Login_Sistema</title>
		<link rel="stylesheet" href="css/login.css" />
	</head>
	<body>
		<!--DIV CENRALIZADA-->
		<div class="container">
			
			<!--FORMULARIO-->
			<form method="post" class="caixa" action="autenticacao/valida.php">
			
				<!--NOME-->
				<div>
					<h1>Login</h1>
				</div>
				
				<table class="distancia">
					<tr>
						<td>Usuário:</td>
						<td><input class="tamanho" name="usuario" id="usuario" type="text" placeholder="Nome de usuario" maxlength="30" /></td>
					</tr>
					<tr>
						<td>Senha:</td>
						<td><input class="tamanho" name="senha" id="senha" type="password" placeholder="Sua senha aqui" minlength="8" maxlength="16" /></td>
					</tr>
				</table>
				
				<input class="botao" name="entrar" type="submit" value="Entrar" />
<?php
	if (isset($_GET['er'])){
		switch($_GET['er']){
			case 1:$msg="Usuario ou senha invalido";break;
		}
		
		echo "<font color='red'>$msg</font>";
	}
?>				
			</form>
		</div>
	</body>
</html>