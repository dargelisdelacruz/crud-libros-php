<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

include_once("includes/db.php");
include_once("includes/funciones.php");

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

<input type="number" name="year" placeholder="Año"
value="<?= $book['year'] ?? '' ?>"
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
<th>year</th>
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
<td><?= $b['year'] ?></td>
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