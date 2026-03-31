<?php
	include ("../autenticacao/conexao.php");
	
	$code = base64_decode($_GET['code']);
	
	if ((is_numeric($code)) && ($code>0)){
		$busca = mysql_fetch_array(mysql_query("select*from projetos where ID_PROJETO=$code limit 1", $conn));
		
		$dt2 = explode("/", $busca['DATA_INICIO']);
		$data2 = $dt2[2]."-".$dt2[1]."-".$dt2[0];
	}else{
		echo "ayfhbov";
	}
	
	if (isset($_POST['Confirmar'])){
		$titulo = $_POST['Titulo'];
		$dt = explode("-", $_POST['Data']);
		$data = $dt[2]."/".$dt[1]."/".$dt[0];
		$descricao = $_POST['Descricao'];
		
		$dados = "update projetos set TITULO = '$titulo', DATA_INICIO = '$data', DESCRICAO = '$descricao' where ID_PROJETO=$code";
		
		if (mysql_query($dados, $conn)){
			echo "<script>location.href= '?pg=".base64_encode('Projetos')."';</script>";
		}else{
			echo mysql_error();
		}
	}
?>

<form method="post">
	<h1>Editar</h1>

	<label for="titulo">TITULO:</label>
	<input id="titulo" name="Titulo" value="<?php echo $busca['TITULO'];?>" type="text" placeholder="Titulo do projeto"/><br><br>

	<label for="data">DATA:</label>
	<input id="data" name="Data" value="<?php echo $data2;?>" type="date"/><br><br>

	<label for="texto">Descrição:</label><br>
	<textarea id="texto" name="Descricao" rows="10" cols="55" placeholder="Descrição do seu projeto..."><?php echo $busca['DESCRICAO'];?></textarea><br>

	<input name="Confirmar" type="submit" value="Atualizar" />
</form>