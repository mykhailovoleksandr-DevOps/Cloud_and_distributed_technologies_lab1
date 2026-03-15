<?php

require '../src/Database.php';

$db = Database::connect();

$method = $_SERVER['REQUEST_METHOD'];
$uri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

header('Content-Type: application/json');

if ($uri[0] !== 'books') {
    echo json_encode(["message" => "endpoint not found"]);
    exit;
}

$id = $uri[1] ?? null;

switch ($method) {

    case 'GET':

        if ($id) {
            $stmt = $db->prepare("SELECT * FROM books WHERE id=?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $stmt = $db->query("SELECT * FROM books");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }

        break;


    case 'POST':

        $data = json_decode(file_get_contents("php://input"), true);

        $stmt = $db->prepare("
            INSERT INTO books(title, author_id, publisher_id)
            VALUES(?,?,?)
        ");

        $stmt->execute([
            $data['title'],
            $data['author_id'],
            $data['publisher_id']
        ]);

        echo json_encode(["status" => "created"]);

        break;


    case 'PUT':

        $data = json_decode(file_get_contents("php://input"), true);

        $stmt = $db->prepare("
            UPDATE books
            SET title=?, author_id=?, publisher_id=?
            WHERE id=?
        ");

        $stmt->execute([
            $data['title'],
            $data['author_id'],
            $data['publisher_id'],
            $id
        ]);

        echo json_encode(["status" => "updated"]);

        break;


    case 'DELETE':

        $stmt = $db->prepare("DELETE FROM books WHERE id=?");
        $stmt->execute([$id]);

        echo json_encode(["status" => "deleted"]);

        break;

}