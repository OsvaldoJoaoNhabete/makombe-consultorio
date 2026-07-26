<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Consultas - Makombe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Estilos específicos apenas para impressão */
        @media print {
            @page { margin: 1.5cm; size: A4; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
            thead { display: table-header-group; }
            tfoot { display: table-footer-group; }
        }
        .print-only { display: none; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- ========================================== -->
    <!-- BARRA DE AÇÕES (VISÍVEL APENAS NO ECRÃ)    -->
    <!-- ========================================== -->
    <div class="no-print max-w-7xl mx-auto p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-2 text-purple-600 hover:text-purple-800 font-medium mb-2">
                    <i class="fas fa-arrow-left"></i> Voltar aos Filtros
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Pré-visualização do Relatório</h1>
                <p class="text-gray-600 text-sm">Revise os dados antes de imprimir ou guardar como PDF.</p>
            </div>
            
            <div class="flex gap-3">
                <button onclick="window.print()" class="inline-flex items-center gap-2 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow-lg transition">
                    <i class="fas fa-print"></i> Imprimir / Guardar PDF
                </button>
                <button onclick="shareReport()" class="inline-flex items-center gap-2 px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded-xl shadow-lg transition">
                    <i class="fas fa-share-alt"></i> Compartilhar Link
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- CONTEÚDO DO RELATÓRIO (VISÍVEL NO ECRÃ E IMPRESSÃO) -->
    <!-- ========================================== -->
    <div class="max-w-7xl mx-auto bg-white shadow-sm border border-gray-200 min-h-screen">
        
        <!-- Cabeçalho Institucional -->
        <div class="p-8 border-b border-gray-200">
            <div class="flex flex-col md:flex-row items-center md:items-start justify-between gap-6">
                <!-- Logótipo e Nome -->
                <div class="flex items-center gap-4">
                    <!-- Substitua pelo caminho real do seu logótipo -->
                    <img src="{{ asset('images/logo-mcm.png') }}" alt="Makombe Logo" class="h-20 w-auto object-contain" 
                         onerror="this.src='https://via.placeholder.com/150x60?text=MAKOMBE'">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">MAKOMBE CONSULTÓRIO MÉDICO</h1>
                        <p class="text-sm text-gray-600">Excelência em Cuidados de Saúde</p>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-map-marker-alt mr-1"></i> Bairro da Polana, Maputo, Moçambique<br>
                            <i class="fas fa-phone mr-1"></i> +258 84 117 88 57 | info@makombe.co.mz
                        </p>
                    </div>
                </div>

                <!-- Título do Relatório -->
                <div class="text-right">
                    <h2 class="text-xl font-bold text-purple-700 uppercase tracking-wide">Relatório de Consultas</h2>
                    <p class="text-sm text-gray-500 mt-1">Gerado em: {{ now()->format('d/m/Y \à\s H:i') }}</p>
                    <p class="text-sm text-gray-500">Por: {{ auth()->user()->name }}</p>
                </div>
            </div>
        </div>

        <!-- Resumo dos Filtros Aplicados -->
        <div class="px-8 py-4 bg-purple-50 border-b border-purple-100">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <span class="block text-xs font-semibold text-purple-600 uppercase">Período</span>
                    <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($validated['start_date'])->format('d/m/Y') }} a {{ \Carbon\Carbon::parse($validated['end_date'])->format('d/m/Y') }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-purple-600 uppercase">Médico</span>
                    <span class="font-medium text-gray-900">{{ $doctorName }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-purple-600 uppercase">Estado</span>
                    <span class="font-medium text-gray-900">{{ $statusLabel }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-purple-600 uppercase">Total de Registos</span>
                    <span class="font-bold text-gray-900 text-lg">{{ $totalConsultas }}</span>
                </div>
            </div>
        </div>

        <!-- Tabela de Dados -->
        <div class="p-8">
            @if($consultations->count() > 0)
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b-2 border-gray-300">
                            <th class="px-4 py-3 text-xs font-bold text-gray-700 uppercase tracking-wider">Data/Hora</th>
                            <th class="px-4 py-3 text-xs font-bold text-gray-700 uppercase tracking-wider">Paciente</th>
                            <th class="px-4 py-3 text-xs font-bold text-gray-700 uppercase tracking-wider">Médico</th>
                            <th class="px-4 py-3 text-xs font-bold text-gray-700 uppercase tracking-wider">Tipo</th>
                            <th class="px-4 py-3 text-xs font-bold text-gray-700 uppercase tracking-wider text-center">Estado</th>
                            <th class="px-4 py-3 text-xs font-bold text-gray-700 uppercase tracking-wider text-right">Valor (MT)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @foreach($consultations as $c)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-900">
                                    {{ \Carbon\Carbon::parse($c->scheduled_at)->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3 text-gray-900 font-medium">
                                    {{ $c->patient->full_name }}
                                    @if($c->is_urgent) <span class="text-red-600 text-xs font-bold ml-1">*</span> @endif
                                </td>
                                <td class="px-4 py-3 text-gray-700">
                                    Dr(a). {{ $c->doctor->name }}<br>
                                    <span class="text-xs text-gray-500">{{ $c->doctor->specialty->name ?? 'Geral' }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-700 capitalize">
                                    {{ str_replace('_', ' ', $c->type) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $statusColors = [
                                            'agendada' => 'text-blue-700 bg-blue-100',
                                            'confirmada' => 'text-green-700 bg-green-100',
                                            'concluida' => 'text-purple-700 bg-purple-100',
                                            'cancelada' => 'text-red-700 bg-red-100',
                                            'faltou' => 'text-gray-700 bg-gray-200',
                                        ];
                                        $color = $statusColors[$c->status] ?? 'text-gray-700 bg-gray-100';
                                    @endphp
                                    <span class="inline-block px-2 py-1 text-xs font-bold rounded-full {{ $color }}">
                                        {{ ucfirst($c->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-900">
                                    {{ number_format($c->total_amount, 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <!-- Rodapé da Tabela com Totais -->
                    <tfoot class="bg-gray-50 border-t-2 border-gray-300 font-bold">
                        <tr>
                            <td colspan="5" class="px-4 py-4 text-right text-gray-700 uppercase text-sm">
                                Total de Receita Confirmada no Período:
                            </td>
                            <td class="px-4 py-4 text-right text-purple-700 text-lg">
                                {{ number_format($totalReceita, 2, ',', '.') }} MT
                            </td>
                        </tr>
                    </tfoot>
                </table>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-file-invoice text-5xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">Nenhum registo encontrado para os filtros selecionados.</p>
                </div>
            @endif
        </div>

        <!-- Rodapé Institucional (Apenas Impressão) -->
        <div class="print-only px-8 py-6 border-t border-gray-200 mt-auto">
            <div class="flex justify-between items-end text-xs text-gray-500">
                <div>
                    <p class="font-semibold text-gray-700">Makombe Consultório Médico</p>
                    <p>NUIT: 123456789 | Maputo, Moçambique</p>
                </div>
                <div class="text-right">
                    <p>Página 1 de 1</p>
                    <p>Documento gerado eletronicamente pelo Sistema Makombe.</p>
                </div>
            </div>
            <!-- Linha para assinatura (opcional) -->
            <div class="mt-12 pt-8 border-t border-dashed border-gray-400 w-64 mx-auto text-center">
                <p class="text-xs text-gray-600">Assinatura e Carimbo da Direção</p>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- SCRIPTS DE AÇÃO                            -->
    <!-- ========================================== -->
    <script>
        // Função para compartilhar o link atual com os filtros
        function shareReport() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                alert('Link do relatório copiado para a área de transferência!');
            }).catch(err => {
                console.error('Erro ao copiar: ', err);
            });
        }

        // Atalho de teclado: Ctrl+P ou Cmd+P para imprimir
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                // O navegador já lida com isso, mas podemos adicionar lógica extra se necessário
            }
        });
    </script>
</body>
</html>