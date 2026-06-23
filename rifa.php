<?php

$gerar = false;
$titulo = '';
$premio = '';
$valor = '';
$quantidade = 50;
$data_sorteio = '';
$imagem_src = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $premio = $_POST['premio'] ?? '';
    $valor = $_POST['valor'] ?? '';
    $quantidade = (int)($_POST['quantidade'] ?? 50);
    $data_sorteio = $_POST['data_sorteio'] ?? '';

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $img_data = file_get_contents($_FILES['imagem']['tmp_name']);
        $img_type = $_FILES['imagem']['type'];
        $imagem_src = 'data:' . $img_type . ';base64,' . base64_encode($img_data);
    }

    $gerar = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Rifas em PHP</title>
    <style>
        
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; display: flex; gap: 20px; }
        
        
        .sidebar { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 300px; height: fit-content; }
        .sidebar h2 { font-size: 1.2rem; margin-top: 0; margin-bottom: 20px; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 0.9rem; margin-bottom: 5px; color: #555; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-gerar { background: #4CAF50; color: white; padding: 10px; width: 100%; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; font-weight: bold; }
        .btn-gerar:hover { background: #45a049; }

        
        .main-content { flex: 1; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header-main { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-imprimir { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-imprimir:hover { background: #0056b3; }
        
        
        .tickets-container { display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; }
        .ticket { display: flex; border: 2px dashed #888; width: 450px; border-radius: 8px; background: #fff; overflow: hidden; position: relative; }
        
        
        .ticket-stub { width: 120px; border-right: 2px dashed #888; padding: 15px; display: flex; flex-direction: column; justify-content: center; position: relative; }
        .stub-line { border-bottom: 1px solid #ccc; margin-bottom: 15px; height: 15px; }
        .stub-label { font-size: 0.7rem; color: #666; margin-top: -14px; position: absolute; background: #fff; padding-right: 5px; }
        .stub-number { position: absolute; right: 5px; top: 15px; transform: rotate(270deg); font-weight: bold; color: #333; letter-spacing: 2px; }

        .ticket-body { flex: 1; padding: 15px; position: relative; display: flex; flex-direction: column; justify-content: space-between; }
        .ticket-title { font-size: 1.1rem; font-weight: bold; color: #2E7D32; margin: 0 0 10px 0; text-transform: uppercase; }
        .ticket-prize { font-size: 0.9rem; margin-bottom: 10px; }
        .prize-highlight { background: #C8E6C9; padding: 2px 5px; font-weight: bold; }
        .ticket-footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 10px; font-weight: bold; font-size: 0.9rem; }
        .ticket-price { color: #2E7D32; font-size: 1.1rem; }
        .ticket-date { color: #555; }
        .ticket-number { font-size: 1.2rem; font-weight: bold; color: #333; text-align: right; margin-top: 5px; }
        .ticket-img-container { width: 60px; height: 60px; text-align: right; position: absolute; bottom: 15px; right: 15px; }
        .ticket-img { max-width: 100%; max-height: 100%; border-radius: 4px; border: 1px solid #ccc; }

        @media print {
            body { background: #fff; padding: 0; display: block; }
            .sidebar, .header-main { display: none !important; }
            .main-content { box-shadow: none; padding: 0; }
            .ticket { page-break-inside: avoid; border-color: #000; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Configurações da Rifa</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Título da Campanha/Rifa:</label>
                <input type="text" name="titulo" value="<?= htmlspecialchars($titulo) ?>" required placeholder="Ex: Ação Entre Amigos">
            </div>
            <div class="form-group">
                <label>Prêmios Rifados:</label>
                <input type="text" name="premio" value="<?= htmlspecialchars($premio) ?>" required placeholder="Ex: Cesta Básica, Ração...">
            </div>
            <div class="form-group">
                <label>Valor por Bilhete (R$):</label>
                <input type="text" name="valor" value="<?= htmlspecialchars($valor) ?>" required placeholder="Ex: 25,00">
            </div>
            <div class="form-group">
                <label>Quantidade de Bilhetes (50 a 500):</label>
                <input type="number" name="quantidade" min="50" max="500" value="<?= htmlspecialchars($quantidade) ?>" required>
            </div>
            <div class="form-group">
                <label>Data do Sorteio:</label>
                <input type="date" name="data_sorteio" value="<?= htmlspecialchars($data_sorteio) ?>" required>
            </div>
            <div class="form-group">
                <label>Imagem do Prêmio (Opcional):</label>
                <input type="file" name="imagem" accept="image/*">
            </div>
            <button type="submit" class="btn-gerar">Gerar Bilhetes</button>
        </form>
    </div>

    <div class="main-content">
        <div class="header-main">
            <h2>Visualização dos Bilhetes</h2>
            <?php if ($gerar): ?>
                <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir Bilhetes</button>
            <?php endif; ?>
        </div>

        <div class="tickets-container">
            <?php
            
            if ($gerar) {
        
                $data_formatada = date('d/m/Y', strtotime($data_sorteio));

                for ($i = 1; $i <= $quantidade; $i++) {
                    $numero_formatado = str_pad($i, 3, "0", STR_PAD_LEFT);
                    ?>
                    
                    <div class="ticket">
                        <div class="ticket-stub">
                            <span class="stub-number">Nº <?= $numero_formatado ?></span>
                            <div style="margin-top: 20px;">
                                <div class="stub-line"><span class="stub-label">Nome</span></div>
                                <div class="stub-line"><span class="stub-label">Endereço</span></div>
                                <div class="stub-line"><span class="stub-label">Telefone</span></div>
                            </div>
                        </div>

                        <div class="ticket-body">
                            <div>
                                <h3 class="ticket-title"><?= htmlspecialchars($titulo) ?></h3>
                                <div class="ticket-prize">
                                    <strong>PRÊMIO:</strong> <span class="prize-highlight"><?= htmlspecialchars($premio) ?></span>
                                </div>
                            </div>

                            <div class="ticket-footer">
                                <div>
                                    <div style="margin-bottom: 5px;">SORTEIO: <span class="ticket-date"><?= $data_formatada ?></span></div>
                                    <div>VALOR: <span class="ticket-price">R$ <?= htmlspecialchars($valor) ?></span></div>
                                </div>
                                <div style="text-align: right;">
                                    <?php if (!empty($imagem_src)): ?>
                                        <div class="ticket-img-container">
                                            <img src="<?= $imagem_src ?>" alt="Prêmio" class="ticket-img">
                                        </div>
                                    <?php endif; ?>
                                    <div class="ticket-number">Nº <?= $numero_formatado ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                }
            } else {
                echo "<p style='color: #666;'>Preencha o formulário ao lado e clique em 'Gerar Bilhetes' para começar.</p>";
            }
            ?>
        </div>
    </div>

</body>
</html>