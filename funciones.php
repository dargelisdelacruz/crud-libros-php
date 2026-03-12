<?php
function getAllBooks(): array
{
    $page = $_GET['page'] ?? 1;
    $page = (int)$page;
    $perPage = 5;
    $offset = ($page - 1) * $perPage;

    $sql = 'SELECT * FROM libros ORDER BY id DESC LIMIT :perPage OFFSET :offset';

    $pdo = db();
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function getBookById(int $id): ?array
{
    $sql = 'SELECT * FROM libros WHERE id = :id';

    $pdo = db();
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch() ?: null;
}





if ($_POST) {

    $action = $_POST['action'] ?? null;

    switch($action){

        case 'store':
            if(empty($_POST['titulo']) || empty($_POST['autor'])){
                die("Todos los campos son obligatorios");
            }

            $stmt = db()->prepare("
                INSERT INTO libros (titulo, autor, year, genero, editorial, status)
                VALUES (:titulo, :autor, :year, :genero, :editorial, :status)
            ");

            $stmt->execute([
                ':titulo' => $_POST['titulo'],
                ':autor' => $_POST['autor'],
                ':year' => $_POST['year'],
                ':genero' => $_POST['genero'],
                ':editorial' => $_POST['editorial'],
                ':status' => $_POST['status']
            ]);

            header("Location: crudarge.php");
            exit;

        case 'edit':

            $stmt = db()->prepare("
                UPDATE libros SET
                titulo=:titulo,
                autor=:autor,
                year=:year,
                genero=:genero,
                editorial=:editorial,
                status=:status
                WHERE id=:id
            ");

            $stmt->execute([
                ':titulo' => $_POST['titulo'],
                ':autor' => $_POST['autor'],
                ':year' => $_POST['year'],
                ':genero' => $_POST['genero'],
                ':editorial' => $_POST['editorial'],
                ':status' => $_POST['status'],
                ':id' => $_POST['id']
            ]);

            header("Location: crudarge.php");
            exit;

        case 'delete':

            $stmt = db()->prepare("DELETE FROM libros WHERE id=:id");
            $stmt->execute([':id'=>$_POST['id']]);

            header("Location: crudarge.php");
            exit;
    }
}


$book = null;
if(isset($_GET['action']) && $_GET['action']==='edit'){
    $book = getBookById((int)$_GET['id']);
}

$books = getAllBooks();