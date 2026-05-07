<?php 
    session_start();
    $correct = $_SESSION["output_correct"];
    unset($_SESSION['output_correct']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Request Service</title>
</head>
<body>
    <div class="container">

        <div class="header">
            
                <a href="../index.php">Подать заявку</a>
                <a href="list.php">Список заявок</a>
            
        </div>

        <div class="main">
            <div class="list">
            

                <?php
                    
                    try{
                        // Подключение к БД
                        $conn = new PDO("mysql:host=localhost;dbname=request_service", "root", "123");
                        // Проверка отправки формы и запись ее данных в БД
                        if(isset($correct) && (!empty($correct["request_type"]) && !empty($correct["name"]) && !empty($correct["message"]))){
                            $sql_insert = "INSERT INTO list_requests (type, username) VALUES (:type, :username)";
                            $stmt = $conn->prepare($sql_insert);
                            $rowsCount = $stmt->execute([":type"=>$correct['request_type'], ":username"=>$correct['name']]);
                        }
                        // Вывод списка заявок
                        $sql_select = "SELECT * FROM list_requests";
                        $list = $conn->query($sql_select);

                        while($output = $list->fetch(PDO::FETCH_ASSOC)){
                            echo "<p> Заявка от " . htmlspecialchars($output["username"]) . ". Тип завяки - " . htmlspecialchars($output["type"]) . "</p>";    
                        }
                    }
                    catch (PDOException $e){
                        echo "Connection failed" . $e->getMessage();
                    }

                ?>


            </div>

        </div>
    </div>
</body>
</html>