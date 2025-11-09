<?php
session_start();

if (!isset($_SESSION['dados_curriculo'])) {
    header('Location: index.php');
    exit;
}

$dados = $_SESSION['dados_curriculo'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currículo Gerado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .curriculo-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .cabecalho {
            text-align: center;
            border-bottom: 2px solid #3498db;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .foto {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .nome {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .contato {
            color: #666;
            margin-bottom: 5px;
        }
        .secao {
            margin-bottom: 30px;
        }
        .secao-titulo {
            color: #34495e;
            border-bottom: 1px solid #3498db;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .item {
            margin-bottom: 15px;
        }
        .item-titulo {
            font-weight: bold;
            color: #2c3e50;
        }
        .item-subtitulo {
            color: #666;
            font-style: italic;
        }
        .acoes {
            text-align: center;
            margin-top: 30px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 0 10px;
        }
        .btn:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="curriculo-container">
        <!-- Cabeçalho -->
        <div class="cabecalho">
            <?php if ($dados['dados_pessoais']['foto']): ?>
                <img src="<?php echo $dados['dados_pessoais']['foto']; ?>" alt="Foto" class="foto">
            <?php endif; ?>
            <h1 class="nome"><?php echo htmlspecialchars($dados['dados_pessoais']['nome']); ?></h1>
            <div class="contato">
                <?php echo htmlspecialchars($dados['dados_pessoais']['email']); ?> | 
                <?php echo htmlspecialchars($dados['dados_pessoais']['telefone']); ?> | 
                <?php echo htmlspecialchars($dados['dados_pessoais']['endereco']); ?>
                <?php if ($dados['dados_pessoais']['linkedin']): ?>
                    | <a href="<?php echo htmlspecialchars($dados['dados_pessoais']['linkedin']); ?>">LinkedIn</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Objetivo -->
        <div class="secao">
            <h2 class="secao-titulo">Objetivo Profissional</h2>
            <p><?php echo nl2br(htmlspecialchars($dados['objetivo'])); ?></p>
        </div>

        <!-- Formação Acadêmica -->
        <div class="secao">
            <h2 class="secao-titulo">Formação Acadêmica</h2>
            <?php foreach ($dados['formacoes'] as $formacao): ?>
                <div class="item">
                    <div class="item-titulo"><?php echo htmlspecialchars($formacao['curso']); ?></div>
                    <div class="item-subtitulo"><?php echo htmlspecialchars($formacao['instituicao']); ?> - <?php echo htmlspecialchars($formacao['nivel']); ?> (<?php echo htmlspecialchars($formacao['ano']); ?>)</div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Experiência Profissional -->
        <div class="secao">
            <h2 class="secao-titulo">Experiência Profissional</h2>
            <?php foreach ($dados['experiencias'] as $experiencia): ?>
                <div class="item">
                    <div class="item-titulo"><?php echo htmlspecialchars($experiencia['cargo']); ?></div>
                    <div class="item-subtitulo"><?php echo htmlspecialchars($experiencia['empresa']); ?> - <?php echo htmlspecialchars($experiencia['periodo']); ?></div>
                    <?php if (!empty($experiencia['descricao'])): ?>
                        <p><?php echo nl2br(htmlspecialchars($experiencia['descricao'])); ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Habilidades -->
        <div class="secao">
            <h2 class="secao-titulo">Habilidades</h2>
            <?php foreach ($dados['habilidades'] as $habilidade): ?>
                <div class="item">
                    <span class="item-titulo"><?php echo htmlspecialchars($habilidade['nome']); ?>:</span>
                    <span><?php echo htmlspecialchars($habilidade['nivel']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Idiomas -->
        <div class="secao">
            <h2 class="secao-titulo">Idiomas</h2>
            <?php foreach ($dados['idiomas'] as $idioma): ?>
                <div class="item">
                    <span class="item-titulo"><?php echo htmlspecialchars($idioma['nome']); ?>:</span>
                    <span><?php echo htmlspecialchars($idioma['nivel']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Ações -->
        <div class="acoes">
            <a href="index.php" class="btn">Criar Novo Currículo</a>
            <button onclick="window.print()" class="btn">Imprimir Currículo</button>
        </div>
    </div>
</body>
</html>