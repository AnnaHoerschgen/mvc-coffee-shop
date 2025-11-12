<?php
function getAllBeverages($onlyAvailable = false) {
    $dsn = 'mysql:host=localhost;dbname=coffee_shop;charset=utf8mb4';
    $user = 'root';
    $pass = '';

    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM beverages";
        if ($onlyAvailable) {
            $sql .= " WHERE available = 1";
        }

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}
?>
