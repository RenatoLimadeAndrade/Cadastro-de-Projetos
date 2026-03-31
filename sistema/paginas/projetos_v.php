<?php
	include ("../autenticacao/conexao.php");
	
	$SQL_U = mysql_query ("select*from usuarios", $conn);
	$quant_u = mysql_num_rows($SQL_U);
	if ($quant_u>0){
		for ($x=0; $x<$quant_u; $x++){
			$linha_u = mysql_fetch_array($SQL_U);
			
			$nome_user[$linha_u['ID_USUARIOS']] = $linha_u['NOME'];
		}
	}
	
	$sql = mysql_query ("select*from projetos", $conn);
	$quant = mysql_num_rows($sql);
?>
<a href="?pg=<?php echo base64_encode('Projeto_CADASTRAR')?>">Novo Projeto</a>

<table border="1">
	<!--CABEÇA DA TABELA-->
	<thead>
		<tr>
			<th>ID_PROJETO</th>
			<th>USUARIOS</th>
			<th>TITULO</th>
			<th>DATA_INICIO</th>
			<th>DESCRIÇÃO</th>
			<th>Editar</th>
		</tr>
	</thead>

	<!--CORPO DA TABELA-->
	<tbody>
<?php
	if ($quant>0){
		for ($x=0; $x<$quant; $x++){
			$linha = mysql_fetch_array($sql);
			
			echo "
				<tr>
					<td>".$linha['ID_PROJETO']."</td>
					<td>".$nome_user[$linha['ID_USUARIOS']]."</td>
					<td>".$linha['TITULO']."</td>
					<td>".$linha['DATA_INICIO']."</td>
					<td>".$linha['DESCRICAO']."</td>
					<td><a href='?pg=".base64_encode('Editar_p')."&code=".base64_encode($linha['ID_PROJETO'])."'>Editar</a></td>
				</tr>
			";
		}
	}
?>
	</tbody>
	
</table>