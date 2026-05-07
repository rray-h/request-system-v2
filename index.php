<?php 
    session_start();
    $errors = $_SESSION["output_wrong"];
    $correct = $_SESSION["output_correct"];

    unset($_SESSION['output_wrong']);
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Request Service</title>
</head>
<body>
    
    <div class="container">

        <div class="header">
            <a href="index.php">Подать заявку</a>
            <a href="php/list.php">Список заявок</a>
        </div>
        <div class="main">

            <div class="request">
                <div class="request__form">
                    <form action="php/handler.php" method="POST">
                        <p>Отправьте заявку</p>
                        <input type="name" placeholder="Ваше имя" name="name" />
                        <input type="email" placeholder="Ваш e-mail" name="email" />
                        <div class="select">
                            <select name="request_type" class="select__custom">
                                <option value="Вопрос">Вопрос</option>
                                <option value="Жалоба">Жалоба</option>
                                <option value="Предложение">Предложение</option>
                            </select>
                        </div>
                        <textarea placeholder="Сообщение..." name="message"></textarea>
                        <input type="submit" value="Отправить" />
                    </form>
                </div>
                <div class="request__output">
                    <?php 

                        if (isset($errors) && !empty($errors)) {
                            foreach ($errors as $error) {
                                echo '<p class="error">' . htmlspecialchars($error) . '</p>';
                            }
                        } elseif (isset($correct) && !empty($correct)) {
                            echo "<p>Здравствуйте" . $correct['name'] . "</p>";
                            echo "<p>Вы создали заявку типа:" . $correct['request_type'] . "</p>";
                            echo "<p>Ваше сообщение:" . $correct['message'] . "</p>";
                            echo "<p>Мы ответив вам на ваш e-mail:" . $correct['email'] . "</p>";
                            
                        }
                        
                    
                    ?>
                </div>
            </div>

        </div>

    </div>

</body>
</html>