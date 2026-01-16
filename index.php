<?php
$output = [];
$result_code = 0;

$command = "python " . __DIR__ . "/main.py";
exec($command, $output, $result_code);

if ($result_code !== 0) {
    echo "Houve um problema na integração: " . implode("\n", $output);
}

$leads = json_decode(file_get_contents("data/leads.json"), true);

$counts = [];
foreach ($leads['leads'] as $l) {
    $status = $l['status'] ?? 'UNKNOWN';
    $counts[$status] = ($counts[$status] ?? 0) + 1;
}

$total = count($leads['leads']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
            background-color: #121214;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #020202;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        header {
            border-bottom: 2px solid #C5D930;
            padding-bottom: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h1 {
            margin: 0;
            color: #C5D930;
            font-size: 24px;
        }

        h2 {
            margin: 0;
            color: #C5D930;
            font-size: 3em;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            padding: 20px;
            border-radius: 8px;
            color: white;
            text-align: center;
            background-color: #121214;
            color: #C5D930;
        }

        .card-value {
            margin-top: 90px;
            font-size: 5em;
            font-weight: bold;
            display: block;
        }

        .card-label {
            font-size: 0.9em;
            opacity: 0.9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            color: #6d6b6b;
        }

        th {
            background-color: #000000;
            color: #ffffff;
        }

        tr {
            background-color: #000000;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .status-up {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">
        <header>
            <h1>Relatório de Leads</h1>
        </header>

        <section class="dashboard-cards">
            <div class="card">
                <h2 class="card-label">Total Clientes</h2>
                <span class="card-value"><?php echo $total ?></span>
            </div>
            <div class="card">
                <canvas id="statusChart"></canvas>
            </div>

        </section>

        <section>
            <h3>Listagem</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Status</th>
                        <th>E-mail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leads['leads'] as $l) { ?>
                        <tr>
                            <td><?= $l["name"] ?></td>
                            <td><?= $l["status"] ?></td>
                            <td><?= $l["email"] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </div>

</body>

<script>
    const data = {
        labels: <?= json_encode(array_keys($counts)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($counts)) ?>
        }]
    };

    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: data
    });
</script>

<script>
    window.addEventListener('load', function() {
        console.log("Iniciando sincronização com Google Sheets...");
        
        fetch('run_sync.php')
            .then(response => response.text())
            .then(data => {
                console.log("Resultado da Sincronização:", data);
            })
            .catch(error => console.error('Erro ao sincronizar:', error));
    });
</script>

</html>
