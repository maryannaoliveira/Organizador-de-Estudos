<section>
    <header>
        <h2 class="text-lg font-extrabold" style="color: #831843;">
            Informações do Perfil
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Atualize sua foto, nome de exibição e endereço de e-mail.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <!-- Formulário oculto para remover a foto -->
    @if($user->avatar)
        <form id="remove-avatar-form" method="post" action="{{ route('profile.avatar.destroy') }}" class="hidden">
            @csrf
            @method('delete')
        </form>
    @endif

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Foto de Perfil -->
        <div>
            <label class="block text-sm font-bold mb-2" style="color: #831843;">
                Foto de Perfil (JPG, JPEG, PNG, WEBP)
            </label>

            <div class="flex flex-wrap items-center gap-4">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" style="width: 64px; height: 64px; min-width: 64px; min-height: 64px; border-radius: 50%; object-fit: cover; object-position: top; border: 2px solid #f472b6;">
                @else
                    <div style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #f472b6, #db2777); color: #ffffff;" class="flex items-center justify-center font-extrabold text-xl">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-3">
                    <!-- Input real escondido (remove o botão cinza padrão e o texto cinza) -->
                    <input id="avatar" name="avatar" type="file" accept="image/*" class="hidden">

                    <!-- Botão Rosa para Escolher Foto -->
                    <label for="avatar"
                           style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); color: #9d174d; border: 1.5px solid #f472b6; border-radius: 10px; padding: 8px 16px; font-size: 12px; font-weight: 700;"
                           class="cursor-pointer hover:brightness-95 transition inline-flex items-center gap-1.5 shadow-sm">
                        Escolher foto
                    </label>

                    <!-- Botão Rosa para Remover Foto -->
                    @if($user->avatar)
                        <button type="button"
                                onclick="if(confirm('Deseja remover sua foto de perfil?')) document.getElementById('remove-avatar-form').submit();"
                                style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%); color: #ffffff; border: 1px solid #9d174d; border-radius: 10px; padding: 8px 16px; font-size: 12px; font-weight: 700;"
                                class="hover:opacity-90 transition cursor-pointer shadow-sm">
                            Remover Foto
                        </button>
                    @endif
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <!-- Nome -->
        <div>
            <x-input-label for="name" value="Nome" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- E-mail -->
        <div>
            <x-input-label for="email" value="E-mail" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        Seu endereço de e-mail ainda não foi verificado.

                        <button form="send-verification" class="underline text-sm text-pink-700 hover:text-pink-900 rounded-md focus:outline-none">
                            Clique aqui para reenviar o e-mail de verificação.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            Um novo link de verificação foi enviado para o seu e-mail.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Botão Salvar -->
        <div class="flex items-center gap-4">
            <x-primary-button>Salvar Alterações</x-primary-button>

            @if (session('status') === 'profile-updated' || session('status') === 'avatar-deleted')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-semibold text-pink-700"
                >Salvo com sucesso!</p>
            @endif
        </div>
    </form>
</section>