<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Personagens Disney</title>
    <link rel="stylesheet" href="style.css">
   <link rel="icon" type="image/x-icon" href="favicon.ico">


</head>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById("pesquisa");
    const cards = document.querySelectorAll(".card");

    input.addEventListener("input", function () {
        const termo = input.value.toLowerCase();

        cards.forEach(card => {
            const textoCard = card.innerText.toLowerCase();

            if (textoCard.includes(termo)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    });
});
</script>
<body>
    <script>
    const inputBusca = document.getElementById('inputPesquisa');
    const cards = document.querySelectorAll('.card');

    inputBusca.addEventListener('input', () => {
        const textoDigitado = inputBusca.value.toLowerCase();

        cards.forEach(card => {
           
            const nomePersonagem = card.querySelector('h2').textContent.toLowerCase();
            
      
            if (nomePersonagem.includes(textoDigitado)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    });
    </script>
<div class="cabecalho">
    <img src="Disney+_logo.svg.png" alt="Logo">
<h1>Personagens da Disney</h1>

</div>

 <div class="barra-pesquisa">
    <input type="text" id="pesquisa" placeholder="Pesquisar personagem...">
</div>

<?php


$url = "https://api.disneyapi.dev/character?pageSize=17";

$context = stream_context_create(['http' => ['timeout' => 10]]);
$response = @file_get_contents($url, false, $context);

$data = $response ? json_decode($response, true) : null;

$personagens = $data['data'] ?? [];
echo "<div class='personagens'>";
foreach ($personagens as $personagem) {
    if (isset($personagem['imageUrl']) && !empty($personagem['imageUrl'])) {
    echo "<div class='card'>";
    echo "<h3>" . $personagem['name'] . "</h3>";
    echo "<p><strong>Filmes:</strong> " . implode(", ", $personagem['films']) . "</p>";
    echo "<img src='" . $personagem['imageUrl'] . "' alt='" . $personagem['name'] . "'>";
    echo "</div>";

    }
}

echo "</div>";
?>



<div class="footer">
    <p><p>© 2026 Catálogo de Personagens Disney</p>
<p>Projeto educacional desenvolvido por Giseliana Rodrigues Silva.</p>
<p>Dados obtidos via API pública.</p><p>
</div>
</body>
</html>