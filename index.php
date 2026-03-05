<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Personagens Disney</title>
    <link href="style.css?v=<?php echo rand();?>" type="text/css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>

<body>

<div class="cabecalho">
    <img src="Disney+_logo.svg.png" alt="Logo">
    <h1>Personagens da Disney</h1>
</div>

<div class="barra-pesquisa">
    <input type="text" id="pesquisa" placeholder="Pesquisar personagem...">
</div>

<?php
$baseUrl = 'https://api.disneyapi.dev/character';
$pageSize = 197; // MÁXIMO
$page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0
        ? (int) $_GET['page']
        : 1;

// Função para buscar dados
function buscarPersonagens($url) {
    $context = stream_context_create(['http' => ['timeout' => 10]]);
    return json_decode(@file_get_contents($url, false, $context));
}

// Primeira busca
$url = $baseUrl . "?page=$page&pageSize=$pageSize";
$data = buscarPersonagens($url);

// Se der erro
if (!$data || !isset($data->data)) {
    echo "Erro ao carregar personagens.";
    exit;
}

$totalPages = $data->info->totalPages;

// Se a página for maior que o total, volta pra 1
if ($page > $totalPages) {
    $page = 1;
    $url = $baseUrl . "?page=1&pageSize=$pageSize";
    $data = buscarPersonagens($url);
}
?>

<div class="personagens">
<?php foreach ($data->data as $personagem): ?>
    <?php if (!empty($personagem->imageUrl)): ?>
        <div class="card">
            <h3><?php echo $personagem->name; ?></h3>

            <p>
                <strong>Filmes:</strong>
                <?php
                echo !empty($personagem->films)
                    ? implode(", ", $personagem->films)
                    : "Nenhum";
                ?>
            </p>

            <img src="<?php echo $personagem->imageUrl; ?>" 
                 alt="<?php echo $personagem->name; ?>">
        </div>
    <?php endif; ?>
<?php endforeach; ?>
</div>


<!-- PAGINAÇÃO -->
<ul class="pagination">
<?php
$range = 2;

// Botão anterior
if ($page > 1) {
    echo "<li><a href='?page=" . ($page - 1) . "'>&laquo;</a></li>";
}

// Intervalo inteligente
$start = max(1, $page - $range);
$end = min($totalPages, $page + $range);

for ($i = $start; $i <= $end; $i++) {
    $ativo = ($i == $page) ? "class='ativo'" : "";
    echo "<li><a href='?page=$i' $ativo>$i</a></li>";
}

// Botão próximo
if ($page < $totalPages) {
    echo "<li><a href='?page=" . ($page + 1) . "'>&raquo;</a></li>";
}
?>
</ul>


<div class="footer">
    <p>© 2026 Catálogo de Personagens Disney.</p>
    <p>Projeto educacional desenvolvido por Giseliana Rodrigues Silva.</p>
    <p>Dados obtidos via API pública.</p>
</div>


<!-- BUSCA -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById("pesquisa");
    const cards = document.querySelectorAll(".card");

    input.addEventListener("input", function () {
        const termo = input.value.toLowerCase();

        cards.forEach(card => {
            const nome = card.querySelector("h3").innerText.toLowerCase();

            if (nome.includes(termo)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    });
});
</script>

</body>
</html>