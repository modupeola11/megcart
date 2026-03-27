<head>
    <link rel="icon" href="asset/images/logo1.png">
</head>
<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
        <img src="/asset/images/logo1.png" style="width: 100px; height: auto" alt="logo" />
        </x-slot>

        <x-validation-errors class="mb-4" />

        @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
        @if (Session::has('status'))
            <div class="alert alert-success">
                <ul>
                    <li>{{ Session::get('status') }}</li>
                </ul>
            </div>
        @endif
        
        @if (Session::has('email'))
            <div class="alert alert-danger">
                <ul>
                    <li>{{ Session::get('email') }}</li>
                </ul>
            </div>
        @endif


        <form method="POST" action="/user/register">
            @csrf

            <div>
                <x-label for="name" value="{{ __('Name') }}" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" value="{{old('name')}}" required autofocus autocomplete="name" />
                 @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mt-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" value="{{old('email')}}" required autocomplete="username" />
                 @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" value="{{old('password')}}" required autocomplete="new-password" />
                 @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

                <x-button class="ms-4">
                    {{ __('Register') }}
                </x-button>
                 <a href="/user/login">Have registered? Login here</a>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>