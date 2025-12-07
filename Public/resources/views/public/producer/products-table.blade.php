@if($products->count() > 0)
    <div class="bg-white rounded-lg shadow-sm border border-neutral-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-neutral-50 border-b border-neutral-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Produit</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Catégorie</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Prix</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Stock</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-neutral-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-neutral-200">
                    @foreach($products as $product)
                        <tr class="hover:bg-neutral-50 transition-colors">
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-16 h-16 bg-neutral-100 rounded-lg overflow-hidden flex-shrink-0">
                                        @if($product->images && is_array($product->images) && count($product->images) > 0 && !empty($product->images[0]))
                                            <img src="{{ $product->images[0] }}" alt="{{ $product->name }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-primary-50">
                                                <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="text-sm font-semibold text-neutral-900 truncate mb-1">{{ $product->name }}</h3>
                                        @if($product->short_description)
                                            <p class="text-xs text-neutral-500 line-clamp-1">{{ $product->short_description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-sm text-neutral-700">{{ $product->category->name ?? 'N/A' }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <div>
                                    <p class="text-sm font-bold text-primary-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                                    <p class="text-xs text-neutral-500">/ {{ $product->unit }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-sm font-medium text-neutral-700">{{ $product->stock }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                    @if($product->status == 'published' && !$product->has_pending_changes && !$product->modification_rejected) bg-green-100 text-green-700
                                    @elseif($product->status == 'pending' || $product->has_pending_changes) bg-yellow-100 text-yellow-700
                                    @elseif($product->modification_rejected) bg-orange-100 text-orange-700
                                    @else bg-red-100 text-red-700
                                    @endif">
                                    @if($product->status == 'published' && !$product->has_pending_changes && !$product->modification_rejected) Publié
                                    @elseif($product->status == 'pending') En attente
                                    @elseif($product->has_pending_changes) Modif. en attente
                                    @elseif($product->modification_rejected) Modif rejetée
                                    @else Rejeté
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('public.producer.product.edit', $product->id) }}" class="p-2 text-primary-600 hover:bg-primary-50 rounded-lg transition-colors" title="Modifier">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('public.products.show', $product->slug) }}" class="p-2 text-neutral-600 hover:bg-neutral-100 rounded-lg transition-colors" title="Voir">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
@else
    <div class="bg-white rounded-xl shadow-soft p-12 text-center">
        <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
        </svg>
        <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucun produit trouvé</h3>
        <p class="text-neutral-600">Aucun produit ne correspond à vos critères de recherche.</p>
    </div>
@endif



