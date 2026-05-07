<?php 
    session_start();

    // Сохранение введенных данных в переменные
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);
    $request_type = htmlspecialchars($_POST["request_type"]);
    $errors = [];

    // Обработка возможных ошибок
    if($name === "" || $email === "" || $message === ""){
        $errors[] = "Одно из полей не заполнено";
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "E-mail неккоректен";
    }
    if(strlen($message) < 10){
        $errors[] = "Сообщение должно быть больше 10 символов";
    }

    // Запись вывода
    if(!empty($errors)){
        $_SESSION["output_wrong"] = $errors;
    }
    else{
        $_SESSION["output_correct"] = ["name"=>$name, "email"=>$email, "request_type"=>$request_type, "message"=>$message];
    }
    
    header("Location: ../index.php");
    exit;
?>