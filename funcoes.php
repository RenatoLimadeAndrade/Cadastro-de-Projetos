<?php
	function menu(){
		echo "
					<ul class='menu'>
				<li>
					<i class='fa-regular fa-user' style='color: #080a4f;'></i>
					<a href='?pg=".base64_encode("Usuarios")."'>Usuários</a>
				</li>
				<li>
					<i class='fa-regular fa-folder' style='color: #080a4f;'></i>
					<a href='?pg=".base64_encode("Projetos")."'>Projetos</a>
				</li>
				<li>
					<i class='fa-solid fa-right-from-bracket' style='color: #080a4f;'></i>
					<a href='../autenticacao/logout.php'>Sair</a>
				</li>
			</ul>
			";
	}
	
	function corpo(){
		$pg = (isset($_GET['pg']))? base64_decode($_GET['pg']):"Home";
		
		switch($pg){
			case "Usuarios": include ("paginas/usuarios.php"); break;
			case "Cadastrar": include ("paginas/cadastro.php"); break;
			case "Editar": include ("paginas/editar.php"); break;
			case "Projetos": include ("paginas/projetos_v.php"); break;
			case "Projeto_CADASTRAR": include ("paginas/projetos.php"); break;
			case "Editar_p": include ("paginas/editar_p.php"); break;
		}
	}
?>