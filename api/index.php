<?php
<?php
$numero = null;
$resultado = null;
$error = null;

function calcularFactorial(int $n): string
{
    $factorial = '1';
    for ($i = 2; $i <= $n; $i++) {
        $factorial = bcmul($factorial, (string)$i);
    }
    return $factorial;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = $_POST['numero'] ?? '';

    if (!is_numeric($raw) || filter_var($raw, FILTER_VALIDATE_INT) === false) {
        $error = "Ingresa un número entero válido.";
    } else {
        $numero = (int)$raw;

        if ($numero < 0) {
            $error = "El factorial no está definido para números negativos.";
        } elseif ($numero > 500) {
            $error = "Ingresa un número entre 0 y 500 para evitar respuestas demasiado grandes.";
        } else {
            $resultado = calcularFactorial($numero);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Factorial de un número - Vercel</title>
</head>
<body>
  <h1>Factorial de un número</h1>
  <form method="POST">
    <input type="number" name="numero" min="0" max="500" step="1" required placeholder="Ej. 5" value="<?= $numero !== null ? htmlspecialchars((string)$numero) : '' ?>">
    <button type="submit">Calcular</button>
  </form>

  <?php if ($error !== null): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
  <?php elseif ($resultado !== null): ?>
    <p><strong><?= $numero ?>!</strong> = <?= htmlspecialchars($resultado) ?></p>
  <?php endif; ?>
</body>
</html>