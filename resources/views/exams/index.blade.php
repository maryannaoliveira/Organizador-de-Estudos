<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Meus Calendários de Estudo
        </h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-medium mb-4 text-gray-900">Criar Novo Calendário Mensal</h3>
            <form action="{{ route('exams.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Título (Ex: Estudos Setembro / Provas)</label>
                    <input type="text" name="title" placeholder="Ex: Cronograma de Setembro" required class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Mês de Referência / Data da Prova</label>
                    <input type="date" name="exam_date" required class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-medium">
                        Criar Calendário
                    </button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($exams as $exam)
                <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
                    <a href="{{ route('exams.show', $exam) }}" class="block flex-1">
                        <h4 class="text-lg font-bold text-gray-900">{{ $exam->title }}</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Mês: <strong>{{ \Carbon\Carbon::parse($exam->exam_date)->locale('pt_BR')->translatedFormat('F / Y') }}</strong>
                        </p>
                        <p class="text-xs text-gray-500 mt-1">{{ $exam->subjects->count() }} matérias cadastradas</p>
                    </a>
                    <form action="{{ route('exams.destroy', $exam) }}" method="POST" onsubmit="return confirm('Excluir?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-500 hover:underline">Excluir</button>
                    </form>
                </div>
            @empty
                <p class="text-gray-500">Nenhum calendário criado ainda.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>