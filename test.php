<?php
// $host = 'localhost';      // хост
// $name = 'my_database';     // имя базы данных
// $user = 'root';        // пользователь
// $pass = '123';           // пароль
// $charset = 'utf8';

// $dsn = "mysql:host=$host;dbname=$name;charset=$charset";
// $options = [
//     PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//     PDO::ATTR_EMULATE_PREPARES => false,
// ];

// try {
//     $pdo = new PDO($dsn, $user, $pass, $options);
//     echo '✅ Успешное подключение к базе данных через PDO!' . PHP_EOL;

//     // Дополнительная проверка — простой запрос
//     $stmt = $pdo->query('SELECT VERSION()');
//     $version = $stmt->fetchColumn();
//     echo 'Версия MySQL: ' . $version . PHP_EOL;
// } catch (PDOException $e) {
//     echo '❌ Ошибка подключения: ' . $e->getMessage() . PHP_EOL;
// }
?>