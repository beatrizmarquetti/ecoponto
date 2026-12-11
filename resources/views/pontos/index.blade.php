<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>EcoPonto - Gestão de Coleta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold text-green-700 mb-4">Pontos de Coleta Seletiva</h1>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h2 class="text-lg font-semibold text-gray-700 mb-2">Novo Ponto de Coleta</h2>
        <form action="{{ route('pontos.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-8 pb-6 border-b">
            @csrf
            <input type="text" name="nome" placeholder="Nome do Ponto" required class="border p-2 rounded">
            <input type="text" name="bairro" placeholder="Bairro" required class="border p-2 rounded">
            <input type="text" name="tipo_residuo" placeholder="Tipo de Resíduo" required class="border p-2 rounded">
            <button type="submit" class="col-span-3 bg-green-600 text-white py-2 rounded font-semibold">
                Cadastrar Ponto
            </button>
        </form>

        <h2 class="text-lg font-semibold text-gray-700 mb-2">Registrar Descarte</h2>
        <form id="form-descarte" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-8 pb-6 border-b"
            onsubmit="this.action = '/pontos/' + document.getElementById('select-ponto').value + '/descartes'">
            @csrf
            <select id="select-ponto" name="ponto_coleta_id" required class="border p-2 rounded bg-white">
                <option value="">Selecione o Ponto...</option>
                @foreach($pontos as $ponto)
                    <option value="{{ $ponto->id }}">
                        {{ $ponto->nome }} ({{ $ponto->bairro }}) {{ $ponto->ativo ? '' : '[Inativo]' }}
                    </option>
                @endforeach
            </select>

            <input type="text" name="cidadao_nome" placeholder="Nome do Cidadão" required class="border p-2 rounded">
            <input type="text" name="peso_kg" placeholder="Peso (kg)" required class="border p-2 rounded">

            <button type="submit" class="col-span-3 bg-green-600 text-white py-2 rounded font-semibold">
                Cadastrar descarte
            </button>
        </form>

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2 text-left">Ponto</th>
                    <th class="border p-2 text-left">Bairro</th>
                    <th class="border p-2 text-left">Resíduo</th>
                    <th class="border p-2 text-center">Status</th>
                    <th class="border p-2 text-center">Total Arrecadado (kg)</th>
                </tr>
            </thead>    
            <tbody>
                @foreach($pontos as $ponto)
                <tr>
                    <td class="border p-2">{{ $ponto->nome }}</td>
                    <td class="border p-2">{{ $ponto->bairro }}</td>
                    <td class="border p-2">{{ $ponto->tipo_residuo }}</td>
                    <td class="border p-2 text-center">{{ $ponto->ativo ? 'Ativo' : 'Inativo' }}</td>
                    <td class="border p-2 text-center font-semibold">
                        {{ number_format($ponto->descartes_sum_peso_kg ?? 0, 2, ',', '.') }} kg
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
