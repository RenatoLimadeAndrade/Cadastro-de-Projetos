<?php
	include ("../autenticacao/conexao.php");
	
	$sql = mysql_query ("select*from usuarios", $conn);
	$quant = mysql_num_rows($sql);
?>
<a href="?pg=<?php echo base64_encode('Cadastrar')?>">Novo Usuário</a>

<table border="1">
	<!--CABEÇA DA TABELA-->
	<thead>
		<tr>
			<th>ID_USUARIOS</th>
			<th>NOME</th>
			<th>USUÁRIO</th>
			<th>EMAIL</th>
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
					<td>".$linha['ID_USUARIOS']."</td>
					<td>".$linha['NOME']."</td>
					<td>".$linha['USUARIO']."</td>
					<td>".$linha['EMAIL']."</td>
					<td><a href='?pg=".base64_encode('Editar')."&code=".base64_encode($linha['ID_USUARIOS'])."'>Editar</a></td>
				</tr>
			";
		}
	}
?>
	</tbody>
	
</table>