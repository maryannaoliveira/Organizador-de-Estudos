<section class="space-y-6" x-data="{ show: @json($errors->userDeletion->isNotEmpty()) }">
    <header>
        <h2 class="text-lg font-extrabold" style="color: #831843;">
            Excluir Conta
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Depois que sua conta for excluída, todos os seus calendários e matérias serão apagados permanentemente.
        </p>
    </header>

    <button
        type="button"
        x-on:click="show = true"
        style="background: linear-gradient(135deg, #e11d48 0%, #be123c 100%); color: #ffffff; border: none; border-radius: 14px; padding: 11px 22px; font-weight: 800; font-size: 0.85rem; cursor: pointer; box-shadow: 0 6px 16px rgba(225, 29, 72, 0.28);"
    >
        Excluir Conta
    </button>

    <template x-teleport="body">
        <div
            x-show="show"
            x-on:keydown.escape.window="show = false"
            style="position: fixed; inset: 0; z-index: 99999;"
        >
            <!-- Fundo escuro desfocado -->
            <div
                x-on:click="show = false"
                style="position: fixed; inset: 0; background: rgba(131, 24, 67, 0.42); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
            ></div>

            <!-- Caixa Retangular Centralizada no Meio da Tela -->
            <div
                style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 100000; width: calc(100% - 32px); max-width: 520px; background: #ffffff; border: 1.5px solid #fbcfe8; border-radius: 20px; padding: 28px 32px; box-shadow: 0 24px 60px rgba(131, 24, 67, 0.30); text-align: left; box-sizing: border-box;"
            >
                <form method="post" action="{{ route('profile.destroy') }}" style="margin: 0;">
                    @csrf
                    @method('delete')

                    <h2 style="color: #831843; font-weight: 800; font-size: 1.2rem; margin: 0 0 8px 0;">
                        Tem certeza de que deseja excluir sua conta?
                    </h2>

                    <p style="color: #6b7280; font-size: 0.875rem; line-height: 1.5; margin: 0 0 20px 0;">
                        Ao excluir sua conta, todos os seus dados serão removidos de forma permanente. Digite sua senha para confirmar.
                    </p>

                    <div style="margin-bottom: 22px;">
                        <label for="delete_password" style="display: block; color: #831843; font-size: 0.8rem; font-weight: 800; margin-bottom: 6px;">
                            Senha
                        </label>

                        <input
                            id="delete_password"
                            name="password"
                            type="password"
                            placeholder="Digite sua senha"
                            required
                            style="width: 100%; background: #ffffff; border: 1.5px solid #f5c2e0; border-radius: 12px; padding: 10px 14px; color: #831843; font-size: 0.92rem; box-sizing: border-box;"
                        />

                        @if ($errors->userDeletion->has('password'))
                            <p style="color: #e11d48; font-size: 0.8rem; font-weight: 700; margin-top: 6px;">
                                Senha incorreta. Tente novamente.
                            </p>
                        @endif
                    </div>

                    <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px;">
                        <button
                            type="button"
                            x-on:click="show = false"
                            style="background: #fdf2f8; color: #831843; border: 1.5px solid #fbcfe8; border-radius: 12px; padding: 10px 18px; font-weight: 800; font-size: 0.82rem; cursor: pointer;"
                        >
                            Cancelar
                        </button>

                        <button
                            type="submit"
                            style="background: linear-gradient(135deg, #e11d48 0%, #be123c 100%); color: #ffffff; border: none; border-radius: 12px; padding: 10px 20px; font-weight: 800; font-size: 0.82rem; cursor: pointer; box-shadow: 0 6px 16px rgba(225, 29, 72, 0.28);"
                        >
                            Excluir Conta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</section>