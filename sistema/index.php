<?php
	include ("../autenticacao/seguranca.php");
	include ("../funcoes.php");
	
	
	protege_pagina();
?>

<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Home Sistema</title>
		<link rel="stylesheet" href="../css/estilo.css" />
		<script src="https://kit.fontawesome.com/cbb84599ef.js" crossorigin="anonymous"></script>
	</head>
	<body>
		<!--Menu-->
		<nav class="nav-bar">
			<!--LOGO-->
			<div class="logo">
				<h1>Cadastro de Projetos</h1>
			</div>
			
			<!--LINKS-->
			<?php menu();?>
		</nav>
		
		<!--PULEI LINHA E IGNOREI AS SOBREPOSIÇÕES ANTERIORES-->
		<br clear="all">
		
		<!--CORPO-->
		<section class="container">
			<?php corpo();?>
		</section>
		
		<!--RODAPÉ-->
		<footer>
			<div class="logo-rodape">
				<h3>Cadastro de Projetos</h3>
				<p>Site de hospedar projetos e compartilhar-los!</p>
			</div>
			
			<b style="color: #080a4f">© Todos os direitos reservados.</b>
		</footer>
	</body>
</html>