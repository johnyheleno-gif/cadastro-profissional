<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Dados do Cadastro</h1>

    <?php

        $nome1 = $_POST["nome1"];
        $idade2 = $_POST["idade2"];
        $profissao3 = $_POST["profissao3"];
        $salario4 = $_POST["salario4"];
        $experiencia5 = $_POST["experiencia5"];

    ?>

    <div class="resultado">

        <p><strong>Nome completo:</strong> <?php echo $nome1; ?></p>

        <p><strong>Idade:</strong> <?php echo $idade2; ?> anos</p>

        <p><strong>Profissão:</strong> <?php echo $profissao3; ?></p>

        <p><strong>Salário pretendido:</strong> R$ <?php echo number_format($salario4, 2, ',', '.'); ?></p>

        <p><strong>Experiência anterior:</strong> <?php echo $experiencia5; ?></p>

    </div>

    <div class="mensagem">
        <h2>Mensagem personalizada</h2>

        <p>
            Olá, <strong><?php echo $nome1; ?></strong>!
            Sua experiência como <strong><?php echo $profissao3; ?></strong>
            é muito importante. 
            Considerando que você informou a seguinte experiência:
            <strong><?php echo $experiencia5; ?></strong>,
            desejamos sucesso em sua busca por uma nova oportunidade profissional!
        </p>
    </div>

    <a href="cadastro.html" class="botao">Voltar ao formulário</a>

</div>

</body>
</html>