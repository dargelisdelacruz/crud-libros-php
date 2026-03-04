<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

const DB_SERVER = '127.0.0.1';
const DB_USER = 'root';
const DB_PASSWORD = '';
const DB_NAME = 'crud_libros';

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $dsn = 'mysql:host='.DB_SERVER.';dbname='.DB_NAME.';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}

function getAllBooks(): array {
    $sql = "SELECT * FROM libros ORDER BY id DESC";
    return db()->query($sql)->fetchAll();
}

function getBookById(int $id): ?array {
    $stmt = db()->prepare("SELECT * FROM libros WHERE id = :id");
    $stmt->bindValue(':id',$id,PDO::PARAM_INT);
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
                INSERT INTO libros (titulo, autor, anio, genero, editorial, status)
                VALUES (:titulo, :autor, :anio, :genero, :editorial, :status)
            ");

            $stmt->execute([
                ':titulo' => $_POST['titulo'],
                ':autor' => $_POST['autor'],
                ':anio' => $_POST['anio'],
                ':genero' => $_POST['genero'],
                ':editorial' => $_POST['editorial'],
                ':status' => $_POST['status']
            ]);

            header("Location: crud_libros.php");
            exit;

        case 'edit':

            $stmt = db()->prepare("
                UPDATE libros SET
                titulo=:titulo,
                autor=:autor,
                anio=:anio,
                genero=:genero,
                editorial=:editorial,
                status=:status
                WHERE id=:id
            ");

            $stmt->execute([
                ':titulo' => $_POST['titulo'],
                ':autor' => $_POST['autor'],
                ':anio' => $_POST['anio'],
                ':genero' => $_POST['genero'],
                ':editorial' => $_POST['editorial'],
                ':status' => $_POST['status'],
                ':id' => $_POST['id']
            ]);

            header("Location: crud_libros.php");
            exit;

        case 'delete':

            $stmt = db()->prepare("DELETE FROM libros WHERE id=:id");
            $stmt->execute([':id'=>$_POST['id']]);

            header("Location: crud_libros.php");
            exit;
    }
}


$book = null;
if(isset($_GET['action']) && $_GET['action']==='edit'){
    $book = getBookById((int)$_GET['id']);
}

$books = getAllBooks();
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>CRUD Libros Dominicanos</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50">

<div class="max-w-6xl mx-auto p-6">

<h1 class="text-2xl font-bold mb-6">📚 Sistema de Libros Dominicanos</h1>

<!-- FORM -->
<form method="POST" class="bg-white p-6 rounded-xl shadow space-y-4">

<input type="hidden" name="action" value="<?= $book ? 'edit':'store' ?>">
<input type="hidden" name="id" value="<?= $book['id'] ?? '' ?>">

<input type="text" name="titulo" placeholder="Título"
value="<?= $book['titulo'] ?? '' ?>"
class="w-full border p-2 rounded">

<input type="text" name="autor" placeholder="Autor"
value="<?= $book['autor'] ?? '' ?>"
class="w-full border p-2 rounded">

<input type="number" name="anio" placeholder="Año"
value="<?= $book['anio'] ?? '' ?>"
class="w-full border p-2 rounded">

<input type="text" name="genero" placeholder="Género"
value="<?= $book['genero'] ?? '' ?>"
class="w-full border p-2 rounded">

<input type="text" name="editorial" placeholder="Editorial"
value="<?= $book['editorial'] ?? '' ?>"
class="w-full border p-2 rounded">

<select name="status" class="w-full border p-2 rounded">
<option value="1" <?= isset($book) && $book['status']==1 ? 'selected':'' ?>>Disponible</option>
<option value="0" <?= isset($book) && $book['status']==0 ? 'selected':'' ?>>No disponible</option>
</select>

<button class="bg-emerald-600 text-white px-4 py-2 rounded">
<?= $book ? 'Actualizar Libro':'Guardar Libro' ?>
</button>

</form>

<!-- TABLE -->
<table class="w-full mt-8 bg-white rounded-xl shadow text-sm">
<thead class="bg-slate-200">
<tr>
<th class="p-3">Título</th>
<th>Autor</th>
<th>Año</th>
<th>Género</th>
<th>Editorial</th>
<th>Estado</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>

<?php foreach($books as $b): ?>
<tr class="border-t">
<td class="p-3"><?= htmlspecialchars($b['titulo']) ?></td>
<td><?= htmlspecialchars($b['autor']) ?></td>
<td><?= $b['anio'] ?></td>
<td><?= htmlspecialchars($b['genero']) ?></td>
<td><?= htmlspecialchars($b['editorial']) ?></td>
<td><?= $b['status'] ? 'Disponible':'No disponible' ?></td>
<td class="space-x-2">
<a href="?action=edit&id=<?= $b['id'] ?>" class="text-blue-600">Editar</a>

<form method="POST" class="inline">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="id" value="<?= $b['id'] ?>">
<button class="text-red-600">Eliminar</button>
</form>

</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

</div>
</body>
</html>