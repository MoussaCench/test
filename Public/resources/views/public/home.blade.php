@extends('public.layouts.app')

@section('title', 'Accueil - Senrecolte')

@section('content')
    <!-- Hero Section -->
    <section class="relative py-16 sm:py-20 md:py-24 lg:py-32 overflow-hidden min-h-[500px] sm:min-h-[550px] md:min-h-[600px] lg:min-h-[700px] flex items-center">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            @if($heroBackground)
                <img 
                    src="{{ $heroBackground }}" 
                    alt="Hero Background" 
                    class="w-full h-full object-cover md:object-cover object-center"
                >
            @elseif(file_exists(public_path('images/hero-background.jpg')))
                <img 
                    src="{{ asset('images/hero-background.jpg') }}" 
                    alt="Hero Background" 
                    class="w-full h-full object-cover md:object-cover object-center"
                >
            @elseif(file_exists(public_path('images/hero-background.png')))
                <img 
                    src="{{ asset('images/hero-background.png') }}" 
                    alt="Hero Background" 
                    class="w-full h-full object-cover md:object-cover object-center"
                >
            @else
                <!-- Fallback gradient if no image -->
                <div class="w-full h-full bg-gradient-to-br from-primary-50 via-white to-secondary-50"></div>
            @endif
            <!-- Overlay noir transparent pour meilleure lisibilité -->
            <div class="absolute inset-0 bg-black/50"></div>
        </div>
        
        <!-- Content -->
        <div class="container mx-auto px-3 sm:px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="fade-in-up" style="animation-delay: 0.1s">
                    <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-display font-bold text-white mb-4 sm:mb-5 md:mb-6 leading-tight drop-shadow-lg px-2">
                        Senrecolte – Le marché agricole digital du Sénégal
                    </h1>
                </div>
                <p class="text-sm sm:text-base md:text-lg lg:text-xl text-white/90 mb-3 sm:mb-4 fade-in-up leading-relaxed drop-shadow-md px-2" style="animation-delay: 0.2s">
                    Achetez directement auprès des producteurs de nos villages.
                </p>
                <p class="text-xs sm:text-sm md:text-base lg:text-lg text-white mb-6 sm:mb-8 md:mb-10 fade-in-up leading-relaxed drop-shadow-md px-2" style="animation-delay: 0.25s">
                    Des produits locaux, naturels et accessibles à Dakar et dans tout le pays.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center fade-in-up px-2" style="animation-delay: 0.3s">
                    <a href="{{ route('public.products.index') }}" class="btn btn-primary text-sm sm:text-base md:text-lg px-6 sm:px-8 md:px-10 py-2.5 sm:py-3 md:py-4 transform hover:scale-105 shadow-lg hover:shadow-xl bg-white text-primary-600 hover:bg-neutral-100 w-full sm:w-auto">
                        <span class="flex items-center justify-center gap-2">
                            <span>Voir les produits</span>
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </span>
                    </a>
                    <a href="{{ route('public.contact', ['type' => 'producer']) }}" class="btn btn-outline text-sm sm:text-base md:text-lg px-6 sm:px-8 md:px-10 py-2.5 sm:py-3 md:py-4 transform hover:scale-105 border-2 border-white text-white hover:bg-white/10 hover:border-white w-full sm:w-auto">
                        Devenir producteur partenaire
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Décoration animée (only if no background image) -->
        @unless(file_exists(public_path('images/hero-background.jpg')) || file_exists(public_path('images/hero-background.png')))
            <div class="absolute top-0 right-0 w-72 h-72 bg-primary-200 rounded-full -mr-36 -mt-36 opacity-20 float"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary-200 rounded-full -ml-48 -mb-48 opacity-20 float" style="animation-delay: 1s;"></div>
            <div class="absolute top-1/2 right-1/4 w-32 h-32 bg-accent-200 rounded-full opacity-10 float" style="animation-delay: 0.5s;"></div>
        @endunless
    </section>

    <!-- Catégories -->
    <section id="categories" class="py-12 sm:py-16 md:py-20 bg-white relative overflow-hidden">
        <div class="container mx-auto px-3 sm:px-4">
            <div class="text-center mb-8 sm:mb-12 md:mb-16 fade-in-up">
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-display font-bold text-neutral-900 mb-2 sm:mb-3 md:mb-4">
                    Nos <span class="text-primary-600">Catégories</span>
                </h2>
                <p class="text-neutral-600 max-w-2xl mx-auto text-sm sm:text-base md:text-lg px-2">
                    Explorez notre sélection de produits par catégorie
                </p>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-2.5 sm:gap-3 md:gap-4 lg:gap-6 xl:gap-8">
                @php
                    $categories = \App\Models\Category::where('is_active', true)->take(6)->get();
                @endphp
                @foreach($categories as $index => $category)
                    <a 
                        href="{{ route('public.products.index', ['categoryFilter' => $category->id]) }}"
                        class="bg-white rounded-lg shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md group"
                        style="animation-delay: {{ $index * 0.05 }}s;"
                    >
                        <div class="relative h-28 xs:h-32 sm:h-36 md:h-44 lg:h-52 xl:h-60 2xl:h-64 bg-gradient-to-br from-neutral-100 to-neutral-200 overflow-hidden">
                            @if($category->image)
                                <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-100 via-primary-50 to-secondary-100 group-hover:from-primary-200 group-hover:via-primary-100 group-hover:to-secondary-200 transition-all duration-300">
                                    <div class="w-16 h-16 md:w-24 md:h-24 text-primary-600 group-hover:scale-110 transition-transform duration-300">
                                        {!! \App\Helpers\CategoryIconHelper::getIcon($category->name) !!}
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="p-2 sm:p-2.5 md:p-3 lg:p-4 xl:p-6">
                            <h3 class="text-[11px] xs:text-xs sm:text-sm md:text-base lg:text-lg xl:text-xl font-semibold text-neutral-900 mb-1 sm:mb-1.5 md:mb-2 lg:mb-3 group-hover:text-primary-600 transition-colors duration-300 line-clamp-2 leading-tight">
                                {{ $category->name }}
                            </h3>
                            @if($category->description)
                                <p class="text-neutral-600 text-[10px] xs:text-xs sm:text-sm leading-relaxed mb-1.5 sm:mb-2 md:mb-3 lg:mb-4 line-clamp-2 hidden sm:block">
                                    {{ $category->description }}
                                </p>
                            @endif
                            <div class="flex items-center text-primary-600 text-[10px] xs:text-xs sm:text-sm md:text-base font-medium group-hover:text-primary-700 transition-colors duration-300">
                                <span class="hidden sm:inline">Voir les produits</span>
                                <span class="sm:hidden">Voir</span>
                                <svg class="w-2.5 h-2.5 xs:w-3 xs:h-3 sm:w-4 sm:h-4 md:w-5 md:h-5 ml-0.5 xs:ml-1 sm:ml-2 transform group-hover:translate-x-1 md:group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Produits populaires -->
    <section class="py-10 sm:py-12 md:py-16 bg-neutral-50">
        <div class="container mx-auto px-3 sm:px-4">
            <div class="text-center mb-8 sm:mb-10 md:mb-12 animate-fade-in">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-display font-bold text-neutral-900 mb-2 sm:mb-3 md:mb-4">
                    Produits Populaires
                </h2>
                <p class="text-neutral-600 max-w-2xl mx-auto text-sm sm:text-base md:text-lg px-2">
                    Découvrez nos produits les plus appréciés
                </p>
            </div>
            
            @livewire(\App\Http\Livewire\Public\ProductList::class, ['limit' => 8], key('product-list-home'))
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-12 sm:py-16 md:py-20 bg-gradient-to-r from-primary-600 via-primary-700 to-primary-600 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full -ml-48 -mt-48 float"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full -mr-48 -mb-48 float" style="animation-delay: 1s;"></div>
        </div>
        <div class="container mx-auto px-3 sm:px-4 text-center relative z-10">
            <div class="fade-in-up">
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-display font-bold mb-4 sm:mb-5 md:mb-6 px-2">
                    Prêt à commander ?
                </h2>
                <p class="text-sm sm:text-base md:text-lg lg:text-xl xl:text-2xl text-primary-100 mb-6 sm:mb-8 md:mb-10 max-w-2xl mx-auto leading-relaxed px-2">
                    Rejoignez-nous et découvrez les meilleurs produits agricoles locaux
                </p>
                <a href="{{ route('public.products.index') }}" class="btn bg-white text-primary-600 hover:bg-neutral-100 inline-block text-sm sm:text-base md:text-lg px-6 sm:px-8 md:px-10 py-2.5 sm:py-3 md:py-4 shadow-2xl transform hover:scale-105 transition-all duration-300">
                    <span class="flex items-center justify-center gap-2">
                        <span>Commencer mes achats</span>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </section>
@endsection

