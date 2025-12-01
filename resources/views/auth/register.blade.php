<x-guest-layout>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div>
        <x-input-label for="name" :value="__('Nome completo')" />
        <x-text-input id="name" class="block mt-1 w-full" type="text"
                      name="name" :value="old('name')" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="email" :value="__('E-mail')" />
        <x-text-input id="email" class="block mt-1 w-full" type="email"
                      name="email" :value="old('email')" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="password" :value="__('Senha')" />
        <x-text-input id="password" class="block mt-1 w-full"
                      type="password" name="password" required />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="password_confirmation" :value="__('Confirmar senha')" />
        <x-text-input id="password_confirmation" class="block mt-1 w-full"
                      type="password" name="password_confirmation" required />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>

    <x-primary-button class="submit-btn mt-5">
        Criar conta
    </x-primary-button>

</form>

</x-guest-layout>
