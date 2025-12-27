<?php
//----------------CONEXAO----------------
//database:dbname='nomedbcriado'; host:'nomeservidor', user & pass
try {
    $pdo = new PDO("mysql:dbname=CRUDPDO; host:localhosto", "root", "");
} catch (PDOException $e) {
    echo "Erro conexão banco de dados: ".$e->getMessage();
    
} catch (Exception $e) {
    echo "Erro genérico: ".$e->getMessage();
}
//-padrao usado mais de uma vez: prepare(), bindValue(), execute()
/*Informações de comando guardadas na var $res, através dela
será feita a substituicao dos parametros*/

//----------------INSERT----------------

$res = $pdo->prepare("INSERT INTO pessoa(nome, telefone, email) VALUES (:nome, :telefone, :email)");
$res->bindValue(":nome", "Roberta");
$res->bindValue(":telefone", "11111111");
$res->bindValue(":email", "Roberta@gmail.com");
$res->execute();


//----------------DELETE----------------

$cmd = $pdo->prepare("DELETE FROM pessoa WHERE id = :id");
$id = 2;
$cmd->bindValue(":id", $id);
$cmd->execute();

//----------------UPDATE----------------

$cmd = $pdo->prepare("UPDATE pessoa SET email = :email WHERE id = :id");
$id = 1;
$email = "maria@gmail.com";
$cmd->bindValue(":id", $id);
$cmd->bindValue(":email", $email);
$cmd->execute();

//----------------SELECT----------------

$cmd = $pdo->prepare("SELECT * FROM pessoa WHERE id = :id");
$cmd->bindValue(":id", 3);
$cmd->execute();
$resultado = $cmd->fetch(PDO::FETCH_ASSOC); //transforma os dados em ARRAY, 'where' traz apenas um registro
//PDO::FETCH_ASSOC para mostrar apenas chave e valor, economizar memoria
foreach ($resultado as $key => $value) {
    echo "$key: $value<br>";
}
//ou
//$cmd->fetchAll(); //transforma os dados vindos do DB em ARRAY, traz todos resgistros

//print_r para ver estrutura de array

/*echo "<pre>";
print_r($resultado);
echo "</pre>";
*/

?>