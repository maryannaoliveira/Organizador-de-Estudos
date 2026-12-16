<nav x-data="{ open: false }" style="width: 100%; padding: 20px 16px 8px 16px; position: relative; z-index: 50;">
    <!-- BLOCO ÚNICO ORGANIZADO NO TOPO -->
    <div style="max-width: 1152px; margin: 0 auto; background: rgba(255, 255, 255, 0.90); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border: 1.5px solid rgba(255, 255, 255, 0.95); border-radius: 22px; box-shadow: 0 10px 30px rgba(157, 23, 77, 0.12); padding: 12px 24px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
        
        <!-- 1. LOGO WAVE OF STUDY À ESQUERDA (ESTÁTICA) -->
        <a href="{{ route('dashboard') }}" style="display: flex; align-items: center; gap: 12px; text-decoration: none;" class="select-none">
            <div class="cal-3d-wrapper">
                <div class="cal-3d-body">
                    <div class="cal-3d-header">
                        <span class="cal-ring"></span>
                        <span class="cal-ring"></span>
                    </div>
                    <div class="cal-3d-base-page">
                        <span class="cal-wave-mini"></span>
                    </div>
                    <div class="cal-flower-badge" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="6.5" r="4" fill="#f9a8d4" stroke="#ffffff" stroke-width="1.2"/>
                            <circle cx="17.2" cy="10.3" r="4" fill="#f472b6" stroke="#ffffff" stroke-width="1.2"/>
                            <circle cx="15.2" cy="16.5" r="4" fill="#f9a8d4" stroke="#ffffff" stroke-width="1.2"/>
                            <circle cx="8.8" cy="16.5" r="4" fill="#f472b6" stroke="#ffffff" stroke-width="1.2"/>
                            <circle cx="6.8" cy="10.3" r="4" fill="#f9a8d4" stroke="#ffffff" stroke-width="1.2"/>
                            <circle cx="12" cy="12" r="2.8" fill="#fef08a" stroke="#db2777" stroke-width="1"/>
                        </svg>
                    </div>
                </div>
            </div>

            <span style="font-weight: 800; letter-spacing: -0.02em; color: #831843; font-size: 1.2rem;">
                Wave of Study
            </span>
        </a>

        <!-- 2. OS TRÊS BOTÕES À DIREITA COM EXATAMENTE A MESMA BORDA E ALTURA -->
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
            
            <!-- Botão 1: Meus Calendários -->
            <a href="{{ route('dashboard') }}"
               style="{{ request()->routeIs('dashboard') ? 'background: #fce7f3; color: #be185d;' : 'background: #fdf2f8; color: #831843;' }} height: 44px; border: 1.5px solid #fbcfe8; border-radius: 14px; padding: 0 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; text-decoration: none; transition: all 0.2s;">
                Meus Calendários
            </a>

            <!-- Botão 2: Foto + Nome + Meu Perfil -->
            <a href="{{ route('profile.edit') }}"
               style="{{ request()->routeIs('profile.edit') ? 'background: #fce7f3;' : 'background: #fdf2f8;' }} height: 44px; border: 1.5px solid #fbcfe8; border-radius: 14px; padding: 0 14px 0 8px; display: inline-flex; align-items: center; gap: 10px; text-decoration: none; transition: all 0.2s;">
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                         alt="Foto de Perfil"
                         style="width: 30px; height: 30px; min-width: 30px; min-height: 30px; border-radius: 50%; object-fit: cover; object-position: top; display: block;">
                @else
                    <span style="width: 30px; height: 30px; min-width: 30px; min-height: 30px; border-radius: 50%; background: linear-gradient(135deg, #f472b6, #db2777); color: #ffffff; font-size: 12px; font-weight: 800; display: flex; align-items: center; justify-content: center;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                @endif

                <div style="line-height: 1.15; text-align: left;">
                    <span style="color: #831843; font-size: 12px; font-weight: 800; display: block;">
                        {{ Auth::user()->name }}
                    </span>
                    <span style="color: #be185d; font-size: 10px; font-weight: 700; display: block;">
                        Meu Perfil
                    </span>
                </div>
            </a>

            <!-- Botão 3: Sair -->
            <form method="POST" action="{{ route('logout') }}" style="margin: 0; display: inline-flex;">
                @csrf
                <button type="submit"
                        style="background: #fdf2f8; color: #831843; height: 44px; border: 1.5px solid #fbcfe8; border-radius: 14px; padding: 0 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; cursor: pointer; transition: all 0.2s;">
                    Sair
                </button>
            </form>

        </div>
    </div>
</nav>