<?php


//Database

//criar a base de dados e tabela no phpmyadmin
/*nome: dbtest
alunos - 2 colunas
    id - int PK AI
    name - varchar(100)
*/

//Connect to database

//$pdo = new PDO('mysql:host=localhost;dbname=dbtest', username:'root', password:'');
try {
    $pdo = new PDO('mysql:host=localhost;dbname=dbtest', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexão bem-sucedida!<br>";

//insert
    //exec() executa SQL diretamente, sem proteção contra SQL Injection.
    //Em produção, deve-se usar prepared statements com prepare() e execute().

//* 1º exemplo - não seguro
//$count = $pdo->exec(statement: "INSERT INTO alunos (name) VALUES ('João')");
//$count = $pdo->exec("INSERT INTO alunos (name) VALUES ('João')");
//$lastId = $pdo->lastInsertId();
//echo "Registos inseridos: " . $count . "and the last inserted id is " .$lastId . "<br>";
 $count = $pdo->exec("INSERT INTO alunos (name) VALUES ('João')");
    $lastId = $pdo->lastInsertId();
    echo "Registos inseridos: $count e o último ID é $lastId<br>";


//* 2º exemplo - prepared statements
//$pdo->beginTransaction();
//$pdo->exec(statement: "INSERT INTO alunos (name) VALUES ('maria')");
//$pdo->exec(statement: "INSERT INTO alunos (name) VALUES ('gomes')");
//$pdo->exec(statement: "INSERT INTO alunos (name) VALUES ('dias')");
//$pdo->exec(statement: "INSERT INTO alunos (name) VALUES ('junior')");
//$pdo->commit();

   $pdo->beginTransaction();
    $pdo->exec("INSERT INTO alunos (name) VALUES ('Maria')");
    $pdo->exec("INSERT INTO alunos (name) VALUES ('Gomes')");
    $pdo->exec("INSERT INTO alunos (name) VALUES ('Dias')");
    $pdo->exec("INSERT INTO alunos (name) VALUES ('Junior')");
    $pdo->commit();

//3º exemplo
//$name = "Ana Silva";
//$stm = $pdo->prepare(query: 'INSERT INTO alunos (name) VALUES (?)');
//$stm->bindValue(1, $name);
//$stm->execute();

  $name = "Ana Silva";
    $stm = $pdo->prepare('INSERT INTO alunos (name) VALUES (?)');
    $stm->bindValue(1, $name);
    $stm->execute();


//update 
//$name = "Carlos M";
//$id = 1;
//$stm = $pdo->prepare(query: 'UPDATE alunos SET name=? where id=?');
//$stm->bindValue(1,$name);
//$stm->bindValue(2,$id);
//$stm->execute();

        $name = "Carlos M";
    $id = 1;
    $stm = $pdo->prepare('UPDATE alunos SET name=? WHERE id=?');
    $stm->bindValue(1, $name);
    $stm->bindValue(2, $id);
    $stm->execute();

    // delete

//$id =2;
//$stm = $pdo->prepare(query:'DELETE FROM alunos where id=?');
//$stm->bindValue(1,$id);
//$stm->execute();
    $id = 2;
    $stm = $pdo->prepare('DELETE FROM alunos WHERE id=?');
    $stm->bindValue(1, $id);
    $stm->execute();

    echo "<hr>";


//select
    $statement = $pdo->prepare('SELECT * FROM alunos');
    $statement->execute();
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $row) {
        echo htmlspecialchars($row['id'] . " - " . $row['name']) . "<br>";
    }

    echo "<hr>";

    // select com parâmetro
    $name = "João";
    $stm = $pdo->prepare('SELECT * FROM alunos WHERE name=?');
    $stm->bindValue(1, $name);
    $stm->execute();
    $rows = $stm->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $row) {
        echo htmlspecialchars($row['id'] . " - " . $row['name']) . "<br>";
    }

} catch (PDOException $e) {
    echo "Erro na conexão ou execução: " . $e->getMessage();
}

?>