<?php
	include ("../autenticacao/conexao.php");
	
	if (isset($_POST['Confirmar'])){
		$titulo = $_POST['Titulo'];
		$dt = explode("-", $_POST['Data']);
		$descricao = $_POST['Descricao'];
		$data = $dt[2]."/".$dt[1]."/".$dt[0];
		
		$dados = "insert into projetos(ID_PROJETO, ID_USUARIOS, TITULO, DATA_INICIO, DESCRICAO) value(null, ".$_SESSION['UsuarioId'].", '$titulo', '$data', '$descricao')";
		
		if (mysql_query($dados, $conn)){
			echo "<script>location.href= '?pg=".base64_encode('Projetos')."';</script>";
		}else{
			echo mysql_error();
		}
	}	
?>

<form method="post">
	<label for="titulo">TITULO:</label>
	<input id="titulo" name="Titulo" type="text" placeholder="Titulo do projeto"/><br><br>

	<label for="data">DATA:</label>
	<input id="data" name="Data" type="date"/><br><br>

	<label for="texto">Descrição:</label><br>
	<textarea id="texto" name="Descricao" rows="10" cols="55" placeholder="Descrição do seu projeto..."></textarea><br>

	<input name="Confirmar" type="submit" value="Cadastrar" />
</form>