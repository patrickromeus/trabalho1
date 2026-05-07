<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Colecionáveis</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body{
            font-family: Arial;
            margin: 30px;
            background: #f4f4f4;
        }

        .card{
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 10px;
        }

        input, select, textarea{
            padding: 10px;
            margin: 5px;
        }
    </style>
</head>
<body>

<h1>Catálogo de Colecionáveis</h1>

<h2>Cadastrar Item</h2>

<form action="/salvar" method="POST">
    @csrf

    <input type="text" name="nome" placeholder="Nome" required>

    <select name="categoria">
        <option value="Carta Pokémon">Carta Pokémon</option>
        <option value="Yu-Gi-Oh">Yu-Gi-Oh</option>
        <option value="Jogo">Jogo</option>
        <option value="Action Figure">Action Figure</option>
    </select>

    <select name="raridade">
        <option value="Comum">Comum</option>
        <option value="Raro">Raro</option>
        <option value="Épica">Épica</option>
        <option value="Lendária">Lendária</option>
    </select>

    <textarea name="descricao" placeholder="Descrição"></textarea>

    <button type="submit">Salvar</button>
</form>

<hr>

<h2>Filtrar Itens</h2>

<select id="categoria">
    <option value="">Todas Categorias</option>
    <option value="Carta Pokémon">Carta Pokémon</option>
    <option value="Yu-Gi-Oh">Yu-Gi-Oh</option>
    <option value="Jogo">Jogo</option>
    <option value="Action Figure">Action Figure</option>
</select>

<select id="raridade">
    <option value="">Todas Raridades</option>
    <option value="Comum">Comum</option>
    <option value="Raro">Raro</option>
    <option value="Épica">Épica</option>
    <option value="Lendária">Lendária</option>
</select>

<input type="text" id="busca" placeholder="Buscar nome...">

<div id="resultado"></div>

<script>
function carregarItens() {

    let categoria = document.getElementById('categoria').value;
    let raridade = document.getElementById('raridade').value;
    let busca = document.getElementById('busca').value;

    fetch(`/buscar?categoria=${categoria}&raridade=${raridade}&busca=${busca}`)
        .then(response => response.text())
        .then(data => {
            document.getElementById('resultado').innerHTML = data;
        });
}

document.getElementById('categoria')
    .addEventListener('change', carregarItens);

document.getElementById('raridade')
    .addEventListener('change', carregarItens);

document.getElementById('busca')
    .addEventListener('keyup', carregarItens);

carregarItens();
</script>

</body>
</html>