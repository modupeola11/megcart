<link rel="icon" href="asset/images/logo1.png">
<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
        <img src="/asset/images/logo1.png" style="width: 100px; height: auto" alt="logo" />
        </x-slot>

        <x-validation-errors class="mb-4" />

        <p style="font-size: 14px; font-family: nunito; font-weight: 800">
			Buyer Login Page
		</p>
        <form method="POST" action="/user/login">
            @csrf
            <div class="mt-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            </div><br><br>

                <x-button class="ms-4">
                    {{ __('Login') }}
                </x-button>
                <a href="/user/register">Have not register? Register here</a>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
