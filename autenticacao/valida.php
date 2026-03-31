<?php
	include ("seguranca.php");
	
	//VERIFICA SE O FORMULARIO ESTÁ ENVIANDO OS DADOS
	if ($_SERVER['REQUEST_METHOD']=='POST'){
		
		//RECEBE AS VARIAVEIS QUE FOI DIGITADA NO FORMULARIO
		$usuario = (isset($_POST['usuario']))? $_POST['usuario']:'';
		$senha = (isset($_POST['senha']))? $_POST['senha']:'';
		
		//UTILIZA A FUNÇÃO CRIADA EM SEGURAÇA.PHP PARA VALIDAR OS DADOS DIGITADOS NO FORMULARIO
		if (Valida_Usuario($usuario, $senha)==true){
			$id_usuario = $_SESSION['UsuarioId'];
			$n1 = gerar_num(3);
			$n2 = gerar_num(2);
			$n3 = gerar_num(4);
			
			$cookie_value = "$n1|$n2|$id_usuario|$n3";
			
			setcookie("relembrar", base64_encode($cookie_value), time()+(2*3600*24), "/"); 
			
			echo "<script>location.href='../sistema';</script>";
		}else{
			echo "<script>location.href='../?er=1';</script>";
		}
	}
	
	function gerar_num($x){
		$y = "";
		for ($a=0; $a<$x; $a++){
			$y .= rand(1,1000);
		}
		return $y;
	}
?>