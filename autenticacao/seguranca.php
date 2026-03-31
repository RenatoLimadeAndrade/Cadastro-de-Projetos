<?php
	//CONFIGURAÇÃO DE SCRIPT
	$_SG ['sensibilidade'] = true;	//USAR SENSIBILIDADE PARA DIFERENCIAR 'renato' DE 'RENATO'
	
	$_SG['abrir_sessao'] = true; //INICIA A SEÇÃO COM SESSION_START

	if ($_SG['abrir_sessao'] == true){
		session_start ();
	}

	//============================================================
	//		FUNÇÃO PARA VALIDAR USUÁRIO
	//============================================================
	function Valida_Usuario($usuario, $senha){
		include ("conexao.php");
		
		//USA A FUNÇÃO PARA DIFERENCIAR O MAIUSCULO DO MINUSCULO O SQL
		$sb = ($_SG ['sensibilidade'])? 'BINARY':'';
		
		//OBRIGA O SQL A ACEITAR ASPAS, BARRAS, ETC
		$n_user = addslashes($usuario);
		$n_pass = addslashes($senha);
		
		//MONTA O CÓDIGO SQL
		$sql = "select*from usuarios where ".$sb." USUARIO='$n_user' and ".$sb." SENHA='$n_pass' limit 1";
		
		//VERIFICAR SE A TABELA NÃO EXISTE
		if (!mysql_query($sql, $conn)){
			exit;
		}
		
		$alock = mysql_query($sql, $conn); //GUARDA A BUSCA DO SQL
		$resultado = mysql_fetch_assoc ($alock); //ASSOCIA OS DADOS POR COLUNA DA TABELA SQL
		
		//VERIFICA SE O USUARIO É INVALIDO
		if (empty($resultado)){
			return false;
		}else{
			//SENDO O USUARIO VALIDO DEFINE-SE OS VALORES DE SEÇÃO
			$_SESSION['UsuarioId'] = $resultado['ID_USUARIOS'];
			$_SESSION['UsuarioNome'] = $resultado['NOME'];
			$_SESSION['UsuarioEmail'] = $resultado['EMAIL'];
			
			return true;
		}
	}
	
	//MANTER A SEÇÃO ATIVA JUNTO DO TIME DO COOKIE
	function usuario_cookie($id_usuario){
		include ("conexao.php");
		
		//USA A FUNÇÃO PARA DIFERENCIAR O MAIUSCULO DO MINUSCULO O SQL
		$sb = ($_SG ['sensibilidade'])? 'BINARY':'';
		
		//OBRIGA O SQL A ACEITAR ASPAS, BARRAS, ETC
		$n_idu = addslashes($id_usuario);
		
		//MONTA O CÓDIGO SQL
		$sql = "select*from usuarios where ".$sb." ID_USUARIOS='$n_idu' limit 1";
		
		//VERIFICAR SE A TABELA NÃO EXISTE
		if (!mysql_query($sql, $conn)){
			exit;
		}
		
		$alock = mysql_query($sql, $conn); //GUARDA A BUSCA DO SQL
		$resultado = mysql_fetch_assoc ($alock); //ASSOCIA OS DADOS POR COLUNA DA TABELA SQL
		
		//VERIFICA SE O USUARIO É INVALIDO
		if (empty($resultado)){
			return false;
		}else{
			//SENDO O USUARIO VALIDO DEFINE-SE OS VALORES DE SEÇÃO
			$_SESSION['UsuarioId'] = $resultado['ID_USUARIOS'];
			$_SESSION['UsuarioNome'] = $resultado['NOME'];
			$_SESSION['UsuarioEmail'] = $resultado['EMAIL'];
			
			return true;
		}
	}
	
	//============================================================
	//		FUNÇÃO PARA PROTEGER A PÁGINA DE INVASORES
	//============================================================
	
	function protege_pagina(){
		//VERIFICA SE EXISTE A VARIAVEL DE SEÇÃO DO ID DE USUARIO
		if (isset($_SESSION['UsuarioId'])){
			//VERIFICA SE EXISTE A VARIAVEL DE COOKIE CRIADA NO VALIDA.PHP
			if (isset($_COOKIE['relembrar'])){
				$desc_cook = base64_decode($_COOKIE['relembrar']);
				$idu = explode("|", $desc_cook);
				
				if (usuario_cookie($idu[2])==false){
					expulsa_visita();
				}
			}else{
				expulsa_visita();
			}
		}else{
			if (isset($_COOKIE['relembrar'])){
				$desc_cook = base64_decode($_COOKIE['relembrar']);
				$idu = explode("|", $desc_cook);
				
				if (usuario_cookie($idu[2])==false){
					expulsa_visita();
				}
			}else{
				expulsa_visita();
			}
		}
	}
	
	//============================================================
	//		FUNÇÃO PARA EXPULSAR VISITANTE
	//============================================================
	
	function expulsa_visita(){
		//REMOVE AS VARIAVEIS DE SEÇÃO CRIADAS NO LOGIN
		unset($_SESSION['UsuarioId'], $_SESSION['UsuarioNome'], $_SESSION['UsuarioEmail']);
		
		//REMOVE TODOS OS DADOS DE SEÇÃO
		session_unset();
		
		//REMOVE COOKIE
		unset($_COOKIE['relembrar']);
		setcookie('relembrar', null, -1, '/');
		
		//REDIRECIONA PARA O LOGIN
		header("Location: ../index.php");
	}
	
	//============================================================
	//		FUNÇÃO PARA FAZER O LOGOUT
	//============================================================
	
	function sair(){
		//REMOVE AS VARIAVEIS DE SEÇÃO CRIADAS NO LOGIN
		unset($_SESSION['UsuarioId'], $_SESSION['UsuarioNome'], $_SESSION['UsuarioEmail']);
		
		//REMOVE TODOS OS DADOS DE SEÇÃO
		session_unset();
		
		//REMOVE COOKIE
		unset($_COOKIE['relembrar']);
		setcookie('relembrar', null, -1, '/');
		
		//REDIRECIONA PARA O LOGIN
		header("Location: ../index.php");
	}
?>