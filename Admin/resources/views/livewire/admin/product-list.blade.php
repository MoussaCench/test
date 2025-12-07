<div>
    <!-- Filtres -->
    <div class="card p-6 mb-6">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    placeholder="Rechercher un produit..." 
                    class="input"
                >
            </div>
            <div class="md:w-48">
                <select wire:model.live="statusFilter" class="input">
                    <option value="">Tous les statuts</option>
                    <option value="approved">Approuvés</option>
                    <option value="pending">En attente</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-neutral-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Produit</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Catégorie</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Producteur</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Prix</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Statut</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200">
                    @forelse($products as $product)
                        <tr class="table-row">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-neutral-900">{{ $product->name }}</div>
                                <div class="text-sm text-neutral-600">{{ $product->slug }}</div>
                            </td>
                            <td class="px-6 py-4 text-neutral-700">{{ $product->category->name }}</td>
                            <td class="px-6 py-4 text-neutral-700">{{ $product->producer->name }}</td>
                            <td class="px-6 py-4 text-neutral-700">{{ number_format($product->price, 0, ',', ' ') }} FCFA</td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                    {{ $product->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}
                                ">
                                    {{ $product->is_approved ? 'Approuvé' : 'En attente' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    @if(!$product->is_approved)
                                        <button 
                                            wire:click="approve({{ $product->id }})"
                                            class="px-3 py-1 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors duration-200"
                                        >
                                            Approuver
                                        </button>
                                        <button 
                                            wire:click="reject({{ $product->id }})"
                                            class="px-3 py-1 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition-colors duration-200"
                                        >
                                            Rejeter
                                        </button>
                                    @else
                                        <span class="text-sm text-neutral-500">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-neutral-500">
                                Aucun produit trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-neutral-200">
            {{ $products->links('livewire.components.pagination.tailwind') }}
        </div>
    </div>
</div>





