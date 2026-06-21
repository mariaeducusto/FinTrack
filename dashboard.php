<?php
require 'config.php';

$sqlResumo = "SELECT tipo, SUM(valor) as total FROM transacoes GROUP BY tipo";
$resumo = $pdo->query($sqlResumo)->fetchAll(PDO::FETCH_KEY_PAIR);

$receitas = $resumo['receita'] ?? 0;
$despesas = $resumo['despesa'] ?? 0;
$saldo = $receitas - $despesas;

$sqlCategorias = "SELECT categoria, SUM(valor) as total FROM transacoes WHERE tipo = 'despesa' GROUP BY categoria";
$dadosCategorias = $pdo->query($sqlCategorias)->fetchAll(PDO::FETCH_ASSOC);

$labelsCat = [];
$valoresCat = [];
foreach ($dadosCategorias as $cat) {
    $labelsCat[] = $cat['categoria'];
    $valoresCat[] = $cat['total'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>FinTrack - Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; }
        .container { max-width: 900px; margin: 0 auto; }
        .cards { display: flex; gap: 20px; margin-bottom: 30px; }
        .card { flex: 1; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center; }
        .card h3 { margin: 0; color: #7f8c8d; font-size: 14px; }
        .card p { margin: 10px 0 0; font-size: 24px; font-weight: bold; }
        .graficos { display: flex; gap: 20px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .chart-container { flex: 1; height: 300px; }
        a { color: #3498db; text-decoration: none; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php">← Voltar para o Parser</a>
    <h2>Dashboard Financeiro Inteligente</h2>

    <div class="cards">
        <div class="card">
            <h3>Total de Receitas</h3>
            <p style="color: #2ecc71;">R$ <?= number_format($receitas, 2, ',', '.') ?></p>
        </div>
        <div class="card">
            <h3>Total de Despesas</h3>
            <p style="color: #e74c3c;">R$ <?= number_format($despesas, 2, ',', '.') ?></p>
        </div>
        <div class="card">
            <h3>Saldo Atual</h3>
            <p style="color: <?= $saldo >= 0 ? '#2ecc71' : '#e74c3c' ?>;">R$ <?= number_format($saldo, 2, ',', '.') ?></p>
        </div>
    </div>

    <div class="graficos">
        <div class="chart-container">
            <canvas id="chartCategorias"></canvas>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('chartCategorias').getContext('2d');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: <?= json_encode($labelsCat) ?>,
        datasets: [{
            data: <?= json_encode($valoresCat) ?>,
            backgroundColor: ['#e74c3c', '#3498db', '#f1c40f', '#9b59b6', '#34495e']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: { display: true, text: 'Distribuição de Despesas por Categoria' }
        }
    }
});
</script>

</body>
</html>