<?php
// recebe.php
// Recebe os dados do formulário, realiza a operação e exibe o resultado.

// Função auxiliar para normalizar números no padrão brasileiro (vírgula) ou ponto.
function normalize_number($str) {
  // Remove espaços
  $str = trim($str);

  // Se tiver tanto ponto quanto vírgula, tentamos heurística simples:
  // - Se a vírgula aparece depois do ponto, supomos ponto como milhar e vírgula decimal: 1.234,56 -> 1234.56
  // - Caso contrário, apenas trocamos vírgula por ponto
  if (strpos($str, ',') !== false && strpos($str, '.') !== false) {
    if (strrpos($str, ',') > strrpos($str, '.')) {
      $str = str_replace('.', '', $str);   // remove separador de milhar
      $str = str_replace(',', '.', $str);  // vírgula como decimal
    } else {
      // situações exóticas: padroniza vírgula como ponto e remove demais pontos
      $str = str_replace(',', '.', $str);
    }
  } else {
    // Apenas vírgula -> troca por ponto; apenas ponto -> mantém
    $str = str_replace(',', '.', $str);
  }
  return $str;
}

// Captura entradas (string bruta)
$n1_raw = isset($_POST['n1']) ? $_POST['n1'] : null;
$n2_raw = isset($_POST['n2']) ? $_POST['n2'] : null;
$op     = isset($_POST['op']) ? $_POST['op'] : null;

// Valida presença
if ($n1_raw === null || $n2_raw === null || $op === null) {
  $erro = "Requisição inválida. Preencha o formulário em calculadora.php.";
} else {
  // Normaliza e valida como float
  $n1_str = normalize_number($n1_raw);
  $n2_str = normalize_number($n2_raw);

  if (!is_numeric($n1_str) || !is_numeric($n2_str)) {
    $erro = "Entrada inválida. Use apenas números (ex.: 12.5 ou 12,5).";
  } else {
    $n1 = floatval($n1_str);
    $n2 = floatval($n2_str);

    // Previne divisão por zero
    if ($op === 'div' && abs($n2) < 1e-15) {
      $erro = "Erro: divisão por zero não é permitida.";
    } else {
      // Calcula conforme operação
      switch ($op) {
        case 'add':
          $simbolo = '+';
          $resultado = $n1 + $n2;
          break;
        case 'sub':
          $simbolo = '−';
          $resultado = $n1 - $n2;
          break;
        case 'mul':
          $simbolo = '×';
          $resultado = $n1 * $n2;
          break;
        case 'div':
          $simbolo = '÷';
          $resultado = $n1 / $n2;
          break;
        default:
          $erro = "Operação inválida.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Resultado - Calculadora PHP Simples</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>Resultado</h1>

    <?php if (isset($erro)): ?>
      <div class="alert error">
        <?= htmlspecialchars($erro) ?>
      </div>
    <?php else: ?>
      <div class="card result">
        <p>
          <strong>Cálculo:</strong>
          <?= htmlspecialchars($n1_raw) ?> <?= $simbolo ?> <?= htmlspecialchars($n2_raw) ?>
        </p>
        <p>
          <strong>Resultado:</strong>
          <?= rtrim(rtrim(number_format($resultado, 10, ',', '.'), '0'), ',') ?>
        </p>
      </div>
    <?php endif; ?>

    <a class="button" href="calculadora.php">← Voltar</a>
  </main>
</body>
</html>
