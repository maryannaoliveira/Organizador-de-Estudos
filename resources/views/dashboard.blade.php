<x-app-layout>
    <div class="w-full px-4 sm:px-8 lg:px-12 pt-6 pb-16">
        <div style="max-width: 960px; margin: 0 auto;">

            <!-- 1. BARRA DO TÍTULO COM A MESMA LARGURA DO BLOCO DE BAIXO E LETRA ROSA -->
            <div style="width: 100%; background: rgba(255, 255, 255, 0.90); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-radius: 20px; border: 1.5px solid rgba(255, 255, 255, 0.95); box-shadow: 0 10px 28px rgba(157, 23, 77, 0.09); padding: 14px 28px; margin-bottom: 24px; text-align: left;">
                <span style="display: block; font-family: 'Plus Jakarta Sans', sans-serif !important; font-weight: 800 !important; font-size: 1.15rem !important; letter-spacing: -0.02em !important; color: #831843 !important; margin: 0;">
                    Meus Calendários de Estudo
                </span>
            </div>

            <!-- 2. BLOCO DE CRIAÇÃO DIRETO E ORGANIZADO -->
            <div style="background: rgba(255, 255, 255, 0.90); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-radius: 22px; border: 1.5px solid rgba(255, 255, 255, 0.95); box-shadow: 0 12px 35px rgba(157, 23, 77, 0.10);"
                 class="p-6 sm:p-8 mb-8">
                
                <h2 style="color: #831843 !important; font-weight: 800; font-size: 1.05rem;" class="mb-4">
                    Criar Novo Calendário Mensal
                </h2>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2.5 rounded-xl mb-4 text-xs font-semibold">
                        Preencha o título e escolha a data de referência.
                    </div>
                @endif

                <form action="{{ route('exams.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    @csrf

                    <div class="md:col-span-5">
                        <label style="color: #831843;" class="block text-xs font-bold mb-1.5">
                            Título (Ex: Estudos Setembro / Provas)
                        </label>
                        <input type="text" name="title" placeholder="Ex: Cronograma de Setembro" required class="w-full">
                    </div>

                    <div class="md:col-span-4">
                        <label style="color: #831843;" class="block text-xs font-bold mb-1.5">
                            Mês de Referência / Data da Prova
                        </label>
                        <input type="date" name="exam_date" required class="w-full">
                    </div>

                    <div class="md:col-span-3">
                        <button type="submit"
                                style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%); color: #ffffff; border-radius: 14px; padding: 12px 20px; font-weight: 800; font-size: 0.875rem; width: 100%; box-shadow: 0 6px 16px rgba(190, 24, 93, 0.25);"
                                class="hover:opacity-95 transition cursor-pointer">
                            Criar Calendário
                        </button>
                    </div>
                </form>
            </div>

            <!-- 3. GRADE HORIZONTAL DOS SEUS CALENDÁRIOS -->
            @if($exams->isEmpty())
                <div style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-radius: 22px;" class="p-10 text-center">
                    <p style="color: #831843;" class="text-sm font-extrabold">
                        Nenhum calendário mensal criado ainda.
                    </p>
                    <p style="color: #6b2146;" class="text-xs mt-1">
                        Preencha os campos acima para criar seu primeiro cronograma!
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($exams as $exam)
                        <div style="background: rgba(255, 255, 255, 0.90); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border-radius: 22px; border: 1.5px solid rgba(255, 255, 255, 0.95); box-shadow: 0 10px 28px rgba(157, 23, 77, 0.08); transition: transform 0.2s ease;"
                             class="p-6 flex items-center justify-between gap-4 hover:-translate-y-1">
                            
                            <a href="{{ route('exams.show', $exam) }}" class="block flex-1">
                                <h3 style="color: #111827;" class="text-lg font-extrabold leading-snug hover:text-pink-700 transition">
                                    {{ $exam->title }}
                                </h3>

                                <p style="color: #4b5563;" class="text-xs mt-1 capitalize">
                                    Mês: <strong style="color: #111827;">{{ \Carbon\Carbon::parse($exam->exam_date)->locale('pt_BR')->translatedFormat('F / Y') }}</strong>
                                </p>

                                <p style="color: #6b7280;" class="text-xs mt-1">
                                    {{ $exam->subjects->count() }} {{ $exam->subjects->count() === 1 ? 'matéria cadastrada' : 'matérias cadastradas' }}
                                </p>
                            </a>

                            <form action="{{ route('exams.destroy', $exam) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este calendário?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: #ef4444;" class="text-xs font-bold hover:underline cursor-pointer">
                                    Excluir
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>