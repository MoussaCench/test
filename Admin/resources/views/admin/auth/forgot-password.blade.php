<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mot de passe oublié - Admin Senrecolte</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-neutral-50 flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-xl shadow-soft p-8">
            <div class="text-center mb-8">
                @php
                    $logo = \App\Models\Setting::where('key', 'logo')->first()?->value;
                    $siteName = \App\Models\Setting::where('key', 'site_name')->first()?->value ?? 'Senrecolte';
                @endphp
                @if($logo)
                    <div class="mb-6 flex justify-center">
                        <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-16 w-auto object-contain">
                    </div>
                @else
                    <div class="w-16 h-16 bg-primary-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <span class="text-white font-bold text-2xl">S</span>
                    </div>
                @endif
                <h1 class="text-2xl font-display font-bold text-neutral-900">Admin {{ $siteName }}</h1>
                <p class="text-neutral-600 mt-2">Mot de passe oublié</p>
            </div>

            @if(session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-neutral-700 mb-2">
                        Adresse email
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required 
                        class="input w-full @error('email') border-red-500 @enderror"
                        placeholder="admin@senrecolte.com"
                        autofocus
                    >
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    Envoyer le lien de réinitialisation
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                    Retour à la connexion
                </a>
            </div>
        </div>
    </div>
</body>
</html>


