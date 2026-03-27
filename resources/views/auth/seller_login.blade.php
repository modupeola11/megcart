<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
        <img src="/asset/images/logo1.png" style="width: 100px; height: auto" alt="logo" />
        </x-slot>

        <x-validation-errors class="mb-4" />

		<p style="font-size: 14px; font-family: nunito; font-weight: 800">
			Seller Login Page
		</p>
		
		 @if (Session::has('status'))
            <div class="alert alert-success">
                <ul>
                    <li style="color: red">{{ Session::get('status') }}</li>
                </ul>
            </div>
        @endif
        
        <form method="POST" action="/seller/login">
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
                 <a href="/seller/register">Have not registered? Register here</a>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
