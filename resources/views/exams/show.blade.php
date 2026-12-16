<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; flex-direction: column; gap: 2px;">
            <a href="{{ route('dashboard') }}" style="color: #be185d !important; font-size: 0.78rem; font-weight: 800; text-decoration: none;" class="hover:underline inline-flex items-center gap-1">
                &larr; Voltar
            </a>
            <h2 style="color: #831843 !important; font-family: 'Plus Jakarta Sans', sans-serif !important; font-weight: 800 !important; font-size: 1.35rem !important; letter-spacing: -0.02em !important; line-height: 1.25 !important; margin: 0 !important;">
                {{ $exam->title }}
            </h2>
        </div>
    </x-slot>

    <div style="max-width: 1152px; margin: 0 auto;" class="py-6 px-4 space-y-6">
        <!-- Cadastro de Matéria (Aula Semanal) ou Evento Único (Prova / Entrega) -->
        <div class="bg-white p-6 sm:p-8 rounded-lg shadow no-print">
            <h3 style="color: #831843 !important; font-weight: 800 !important;" class="text-lg mb-4">
                1. Adicione suas aulas, provas ou entregas
            </h3>
            
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2.5 rounded-xl mb-4 text-sm font-semibold">
                    Preencha o nome e selecione os dias da semana (para aula) ou a data exata (para prova/entrega).
                </div>
            @endif

            <form action="{{ route('exams.subjects.store', $exam) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label style="color: #831843;" class="block text-xs font-bold mb-1.5">
                            Nome da matéria, prova ou trabalho:
                        </label>
                        <input type="text" name="name" placeholder="Ex: Aula de Matemática ou Entrega de Projeto" required class="w-full">
                    </div>

                    <div>
                        <label style="color: #831843;" class="block text-xs font-bold mb-1.5">
                            É aula semanal ou entrega/prova?
                        </label>
                        <select name="type" id="activity-type" onchange="toggleActivityType()" class="w-full">
                            <option value="weekly">Aula semanal (repete na semana)</option>
                            <option value="single">Prova / Entrega de projeto (data única)</option>
                        </select>
                    </div>
                </div>

                <!-- Opção A: Dias da semana (para aulas) -->
                <div id="weekly-box" class="flex flex-wrap gap-2 items-center pt-1">
                    <span style="color: #831843;" class="text-xs font-bold mr-1">Dias da aula:</span>
                    @php
                        $days = [1 => 'Segunda', 2 => 'Terça', 3 => 'Quarta', 4 => 'Quinta', 5 => 'Sexta', 6 => 'Sábado', 0 => 'Domingo'];
                    @endphp
                    @foreach($days as $num => $label)
                        <label style="background: #fdf2f8; border: 1.5px solid #fbcfe8; color: #831843; border-radius: 12px;"
                               class="inline-flex items-center space-x-2 px-3 py-1.5 cursor-pointer hover:bg-pink-100 text-xs font-bold transition">
                            <input type="checkbox" name="days_of_week[]" value="{{ $num }}" style="accent-color: #db2777;" class="rounded">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>

                <!-- Opção B: Data única (para prova ou entrega de projeto) -->
                <div id="single-box" class="hidden">
                    <label style="color: #831843;" class="block text-xs font-bold mb-1.5">
                        Qual dia será a entrega ou prova?
                    </label>
                    <input type="date" name="specific_date">
                </div>

                <div class="pt-1">
                    <button type="submit"
                            style="background: linear-gradient(135deg, #f43f8e 0%, #be185d 100%); color: #ffffff; border-radius: 14px; padding: 11px 22px; font-weight: 800; font-size: 0.875rem; box-shadow: 0 6px 16px rgba(190, 24, 93, 0.25); border: none; cursor: pointer;"
                            class="hover:opacity-95 transition">
                        + Adicionar ao Plano
                    </button>
                </div>
            </form>

            <!-- Lista de Itens Adicionados -->
            @if($exam->subjects->isNotEmpty())
                @php
                    $shortDays = [0 => 'Dom', 1 => 'Seg', 2 => 'Ter', 3 => 'Qua', 4 => 'Qui', 5 => 'Sex', 6 => 'Sáb'];
                @endphp
                <div class="flex flex-wrap gap-2.5 mt-5 pt-4" style="border-top: 1.5px solid #fce7f3;">
                    @foreach($exam->subjects as $subject)
                        <div style="{{ $subject->specific_date ? 'background: #fce7f3; border: 1.5px solid #f472b6; color: #831843;' : 'background: #fdf2f8; border: 1.5px solid #fbcfe8; color: #831843;' }} border-radius: 999px;"
                             class="inline-flex items-center gap-2 text-xs px-3.5 py-1.5 font-semibold">
                            <strong style="color: #831843;">{{ $subject->name }}</strong>
                            <span style="color: #be185d;">
                                @if($subject->specific_date)
                                    (Dia {{ \Carbon\Carbon::parse($subject->specific_date)->format('d/m') }})
                                @else
                                    ({{ collect($subject->days_of_week)->map(fn($d) => $shortDays[$d])->join(', ') }})
                                @endif
                            </span>
                            <form action="{{ route('exams.subjects.destroy', [$exam, $subject]) }}" method="POST" class="inline" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: #be185d;" class="font-extrabold ml-1 hover:text-pink-900 cursor-pointer">&times;</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- GRADE DO CALENDÁRIO -->
        <div class="bg-white p-6 sm:p-8 rounded-lg shadow print-card">
            <div style="display: flex; align-items: center; justify-content: space-between; position: relative; margin-bottom: 28px; min-height: 40px;">
                <h2 style="color: #831843 !important; font-weight: 800 !important; margin: 0 auto !important;" class="text-center text-xl sm:text-2xl uppercase tracking-wide print-title">
                    ATIVIDADES DO MÊS DE {{ mb_strtoupper($refDate->locale('pt_BR')->translatedFormat('F - Y')) }}
                </h2>

                <div style="position: absolute; right: 0;" class="no-print">
                    <button type="button" onclick="window.print()"
                            style="background: #fdf2f8 !important; color: #831843 !important; border: 1.5px solid #fbcfe8 !important; padding: 10px 18px; border-radius: 14px; font-weight: 800; font-size: 13px; cursor: pointer; box-shadow: 0 4px 12px rgba(157, 23, 77, 0.08);">
                        🖨️ Imprimir / Salvar PDF
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table style="width: 100%; table-layout: fixed; border-collapse: collapse; border: 1.5px solid #f472b6;" class="w-full calendar-table">
                    <thead>
                        <tr>
                            @foreach(['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado', 'Domingo'] as $weekDay)
                                <th style="width: 14.2857%; border: 1px solid #f472b6; background: #fce7f3; color: #831843;" class="py-2.5 px-2 text-center font-bold text-xs sm:text-sm">
                                    {{ $weekDay }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_chunk($calendarDays, 7) as $week)
                            <tr>
                                @foreach($week as $day)
                                    @php
                                        $isCurrentMonth = $day->month === $refDate->month;
                                        $dateKey = $day->format('Y-m-d');
                                        $daySessions = $sessions[$dateKey] ?? collect();
                                    @endphp
                                    <td style="width: 14.2857%; height: 105px; border: 1px solid #f9a8d4; vertical-align: top; padding: 6px; box-sizing: border-box;"
                                        class="{{ $isCurrentMonth ? 'bg-white' : 'bg-pink-50/40' }} calendar-cell">
                                        @if($isCurrentMonth)
                                            <div style="color: #831843; text-align: right; font-weight: 800; font-size: 12px; line-height: 1; margin-bottom: 5px;">
                                                {{ $day->day }}
                                            </div>

                                            <div style="display: flex; flex-direction: column; gap: 4px; width: 100%;">
                                                @foreach($daySessions as $session)
                                                    <form action="{{ route('sessions.toggle', $session) }}" method="POST" style="margin: 0; width: 100%; display: block;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                                style="{{ $session->completed ? 'background: #fdf2f8; color: #9d174d; opacity: 0.55; text-decoration: line-through; border: 1px solid #fbcfe8;' : ($session->subject->specific_date ? 'background: #fce7f3; color: #be185d; font-weight: 700; border: 1px solid #f9a8d4;' : 'background: #fdf2f8; color: #831843; font-weight: 600; border: 1px solid #fbcfe8;') }} display: block; width: 100%; min-width: 100%; max-width: 100%; text-align: left; box-sizing: border-box; border-radius: 6px; padding: 3px 6px; font-size: 11px; line-height: 1.25; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; cursor: pointer;">
                                                            • {{ $session->subject->name }}
                                                        </button>
                                                    </form>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function toggleActivityType() {
            const type = document.getElementById('activity-type').value;
            document.getElementById('weekly-box').classList.toggle('hidden', type !== 'weekly');
            document.getElementById('single-box').classList.toggle('hidden', type !== 'single');
        }
    </script>

    <style>
        @media print {
            @page {
                size: A4 landscape;
                margin: 0;
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                box-sizing: border-box !important;
            }
            html, body {
                width: 297mm !important;
                height: 210mm !important;
                max-height: 210mm !important;
                overflow: hidden !important;
                margin: 0 !important;
                padding: 8mm 10mm !important;
                background-color: #f9e6f7 !important;
            }
            .min-h-screen {
                min-height: auto !important;
                height: auto !important;
            }
            nav, header, .no-print {
                display: none !important;
            }
            main > div {
                padding: 0 !important;
                margin: 0 auto !important;
                max-width: 100% !important;
            }
            .print-card {
                padding: 14px 18px !important;
                box-shadow: none !important;
                border: 1.5px solid #fbcfe8 !important;
                background: rgba(255, 255, 255, 0.94) !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            .print-title {
                font-size: 16px !important;
                margin-bottom: 10px !important;
            }
            .calendar-table {
                border-collapse: collapse !important;
                overflow: visible !important;
                border: 1.5px solid #f472b6 !important;
            }
            .calendar-table th {
                padding: 6px 4px !important;
                font-size: 11px !important;
                border: 1px solid #f472b6 !important;
            }
            .calendar-cell {
                height: 27mm !important;
                padding: 4px 5px !important;
                border: 1px solid #f472b6 !important;
            }
        }
    </style>
</x-app-layout>