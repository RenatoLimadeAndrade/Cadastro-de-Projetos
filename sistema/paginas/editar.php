<?php
	include ("../autenticacao/conexao.php");
	
	$code = base64_decode($_GET['code']);
	
	if ((is_numeric($code)) && ($code>0)){
		$busca = mysql_fetch_array(mysql_query("select*from usuarios where ID_USUARIOS=$code limit 1", $conn));
	}else{
		echo "ayfhbov";
	}
	
	if (isset($_POST['Confirmar'])){
		$nome = $_POST['Nome'];
		$usuario = $_POST['Usuario'];
		$email = $_POST['Email'];
		$senha = $_POST['Senha'];
		
		$dados = "update usuarios set NOME = '$nome', USUARIO = '$usuario', EMAIL = '$email', SENHA = '$senha' where ID_USUARIOS=$code";
		
		if (mysql_query($dados, $conn)){
			echo "<script>location.href= '?pg=".base64_encode('Usuarios')."';</script>";
		}else{
			echo mysql_error();
		}
	}
?>

<form method="post">
	<h1>Editar</h1>
	
	<label for="nome">NOME:</label>
	<input id="nome" name="Nome" value="<?php echo $busca['NOME']?>" type="text" maxlength="250"/>
	
	<label for="usuario">USUÁRIO:</label>
	<input id="usuario" name="Usuario" value="<?php echo $busca['USUARIO']?>" type="text" maxlength="30"/>
	
	<label for="email">EMAIL</label>
	<input id="email" name="Email" value="<?php echo $busca['EMAIL']?>" type="email"/>
	
	<label for="senha">SENHA:</label>
	<input id="senha" name="Senha" value="<?php echo $busca['SENHA']?>" type="password" minlength="8" minlength="16"/>
	
	<input name="Confirmar" type="submit" value="Atualizar dados" />
</form>
