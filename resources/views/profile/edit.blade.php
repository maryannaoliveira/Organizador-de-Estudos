<x-app-layout>
    <div style="width: 100%; padding: 28px 16px 64px 16px; box-sizing: border-box;">
        <div style="width: 100%; max-width: 720px; margin: 0 auto; display: flex; flex-direction: column; gap: 22px;">
            
            <!-- Cabeçalho Limpo Direto Sobre as Ondas -->
            <div style="padding-bottom: 4px;">
                <h1 style="color: #831843; font-weight: 800; letter-spacing: -0.025em; font-size: 1.5rem; margin: 0;">
                    Meu Perfil
                </h1>
                <p style="color: #6b2146; font-size: 0.875rem; margin: 4px 0 0 0;">
                    Gerencie sua foto, informações pessoais e senha de acesso.
                </p>
            </div>

            <!-- Cartão 1: Informações e Foto -->
            <div class="bg-white shadow sm:rounded-lg" style="padding: 28px 32px;">
                <div style="max-width: 540px;">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Cartão 2: Alterar Senha -->
            <div class="bg-white shadow sm:rounded-lg" style="padding: 28px 32px;">
                <div style="max-width: 540px;">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Cartão 3: Excluir Conta -->
            <div class="bg-white shadow sm:rounded-lg" style="padding: 28px 32px;">
                <div style="max-width: 540px;">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>