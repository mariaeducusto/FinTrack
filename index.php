<?php
require 'config.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['extrato'])) {
    $textoExtrato = $_POST['extrato'];
    
    
    $padrao = '/(\d{2}\/\d{2}(?:\/\d{4})?)\s+(.+?)\s+(-?[\d.,]+)/';
    
    preg_match_all($padrao, $textoExtrato, $matches, PREG_SET_ORDER);
    
    $inseridos = 0;
    
    foreach ($matches as $linha) {
        $dataRaw = $linha[1];
        $descricao = trim($linha[2]);
        $valorRaw = str_replace(',', '.', $linha[3]);
        $valor = (float)$valorRaw;
        
       
        if (strlen($dataRaw) == 5) {
            $dataFormato = DateTime::createFromFormat('d/m', $dataRaw);
            $dataSql = $dataFormato->format('Y') . '-' . $dataFormato->format('m-d');
        } else {
            $dataFormato = DateTime::createFromFormat('d/m/Y', $dataRaw);
            $dataSql = $dataFormato->format('Y-m-d');
        }
        
        
        $tipo = ($valor < 0) ? 'despesa' : 'receita';
        $valor = abs($valor); 
        
       
        $descUpper = strtoupper($descricao);
        if (strpos($descUpper, 'SUPERMERCADO') !== false || strpos($descUpper, 'IFOOD') !== false) {
            $categoria = 'Alimentação';
        } elseif (strpos($descUpper, 'POSTO') !== false || strpos($descUpper, 'UBER') !== false) {
            $categoria = 'Transporte';
        } elseif (strpos($descUpper, 'ACADEMIA') !== false || strpos($descUpper, 'GYM') !== false) {
            $categoria = 'Saúde/Fitness';
        } elseif ($tipo === 'receita') {
            $categoria = 'Salário/Entradas';
        } else {
            $categoria = 'Outros';
        }
        
      
        $stmt = $pdo->prepare("INSERT INTO transacoes (data_transacao, descricao, categoria, valor, tipo) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$dataSql, $descricao, $categoria, $valor, $tipo]);
        $inseridos++;
    }
    
    $mensagem = "<div class='alert success'>Sucesso! $inseridos transações foram processadas e salvas.</div>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>FinTrack AI Lite - Parser</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; color: #333; padding: 40px; }
        .container { max-width: 600px; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 0 auto; }
        h2 { color: #2c3e50; margin-top: 0; }
        textarea { width: 100%; height: 150px; padding: 10px; border: 1px solid #ddd; border-radius: 4px; resize: none; box-sizing: border-box; }
        button { background: #3498db; color: white; border: none; padding: 12px 20px; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; margin-top: 15px; }
        button:hover { background: #2980b9; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; }
        .link-dash { display: block; text-align: center; margin-top: 20px; color: #3498db; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>FinTrack AI Lite </h2>
    <p>Cole as linhas do seu extrato bancário abaixo para o sistema processar via Regex e classificar.</p>
    
    <?= $mensagem ?>

    <form method="POST">
        <textarea name="extrato" placeholder="Exemplo:&#10;20/06/2026 IFOOD -45.90&#10;21/06/2026 ACADEMIA GYM -90.00&#10;21/06/2026 PIX RECEBIDO 500.00"></textarea>
        <button type="submit">Processar e Salvar</button>
    </form>
    
    <a href="dashboard.php" class="link-dash">Ver Dashboard de Gráficos →</a>
</div>

</body>
</html>