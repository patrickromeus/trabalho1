@forelse($items as $item)

<div class="card">
    <h3>{{ $item->nome }}</h3>

    <p>
        <strong>Categoria:</strong>
        {{ $item->categoria }}
    </p>

    <p>
        <strong>Raridade:</strong>
        {{ $item->raridade }}
    </p>

    <p>{{ $item->descricao }}</p>
</div>

@empty

<p>Nenhum item encontrado.</p>

@endforelse