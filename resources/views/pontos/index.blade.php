<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>EcoPonto - Gestão de Coleta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold text-green-700 mb-4">Pontos de Coleta Seletiva</h1>

        <form action="{{ route('pontos.store') }}" method="POST" class="grid grid-cols-3 gap-3 mb-6">
            @csrf
            <input type="text" name="nome" placeholder="Nome do Ponto" required class="border p-2 rounded">
            <input type="text" name="bairro" placeholder="Bairro" required class="border p-2 rounded">
            <input type="text" name="tipo_residuo" placeholder="Tipo de Resíduo" required class="border p-2 rounded">
            <button type="submit" class="col-span-3 bg-green-600 text-white py-2 rounded font-semibold">
                Cadastrar Ponto
            </button>
        </form>

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2 text-left">Ponto</th>
                    <th class="border p-2 text-left">Bairro</th>
                    <th class="border p-2 text-left">Resíduo</th>
                    <th class="border p-2 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pontos as $ponto)
                <tr>
                    <td class="border p-2">{{ $ponto->nome }}</td>
                    <td class="border p-2">{{ $ponto->bairro }}</td>
                    <td class="border p-2">{{ $ponto->tipo_residuo }}</td>
                    <td class="border p-2 text-center">{{ $ponto->ativo ? 'Ativo' : 'Inativo' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
