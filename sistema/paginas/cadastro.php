<?php
	include ("../autenticacao/conexao.php");

	if (isset($_POST['Confirmar'])){
		$nome = $_POST['Nome'];
		$usuario = $_POST['Usuario'];
		$email = $_POST['Email'];
		$senha = $_POST['Senha'];
		
		$dados = "insert into usuarios(ID_USUARIOS, NOME, USUARIO, EMAIL, SENHA) value(null, '$nome', '$usuario', '$email', '$senha')";
		
		if (mysql_query($dados, $conn)){
			echo "<script>location.href= '?pg=".base64_encode('Usuarios')."';</script>";
		}else{
			
			echo mysql_error();
		}
	}
?>

<form method="post">
	<h1>Cadastre</h1>
	
	<label for="nome">NOME:</label>
	<input id="nome" name="Nome" type="text" maxlength="250"/>
	
	<label for="usuario">USUÁRIO:</label>
	<input id="usuario" name="Usuario" type="text" maxlength="30"/>
	
	<label for="email">EMAIL</label>
	<input id="email" name="Email" type="email"/>
	
	<label for="senha">SENHA:</label>
	<input id="senha" name="Senha" type="password" minlength="8" minlength="16"/>
	
	<input name="Confirmar" type="submit" value="Cadastrar" />
</form>