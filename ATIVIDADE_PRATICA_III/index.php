<?php
$pais_buscado = isset($_GET['pais']) ? $_GET['pais'] : '';
if ($pais_buscado) {
    $url = "https://restcountries.com/v3.1/name/" . urlencode($pais_buscado);
} else {
    $url = "https://restcountries.com/v3.1/all";
}
$resposta = file_get_contents($url);
$dados = json_decode($resposta, true);

function mostrarPais($pais) {
    $nome = $pais['name']['common'] ?? 'N/A';
    $bandeira = $pais['flags']['png'] ?? '';
    $capital = !empty($pais['capital'][0]) ? $pais['capital'][0] : 'N/A';
    $regiao = $pais['region'] ?? 'N/A';
    $subregiao = $pais['subregion'] ?? 'N/A';
    $populacao = $pais['population'] ?? 'N/A';
    $moeda = isset($pais['currencies']) ? implode(', ', array_keys($pais['currencies'])) : 'N/A';
    $linguas = isset($pais['languages']) ? implode(', ', $pais['languages']) : 'N/A';

    echo "<div style='border:1px solid #ccc; margin-bottom:20px; padding:10px'>";
    echo "<h2>$nome</h2>";
    if ($bandeira) echo "<img src='$bandeira' width='100' alt='Bandeira de $nome'><br>";
    echo "Capital: $capital<br>";
    echo "Região: $regiao | Sub-região: $subregiao<br>";
    echo "População: $populacao<br>";
    echo "Moedas: $moeda<br>";
    echo "Línguas: $linguas<br>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Países - REST Countries API</title>
</head>
<body>
    <h1>Buscar informações de países</h1>
    <form method="get">
        <input type="text" name="pais" placeholder="Digite o nome do país" value="<?= htmlspecialchars($pais_buscado) ?>">
        <button type="submit">Buscar</button>
    </form>
    <?php
    if ($dados) {
        foreach ($dados as $pais) {
            mostrarPais($pais);
        }
    } else {
        echo "<p>Nenhum país encontrado ou erro na consulta.</p>";
    }
    ?>
</body>
</html>
