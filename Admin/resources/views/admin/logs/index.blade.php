@extends('admin.layouts.app')

@section('title', 'Logs Généraux - Admin Senrecolte')
@section('page-title', 'Logs Généraux')

@section('content')
<div class="space-y-6">
    <!-- Filtres -->
    <div class="bg-white rounded-xl shadow-md p-6 border border-neutral-200">
        <form method="GET" action="{{ route('admin.logs.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Recherche</label>
                    <div class="relative">
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Admin, action, ressource..." 
                            autocomplete="off" 
                            class="w-full pl-10 pr-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                        >
                        <svg class="w-5 h-5 text-neutral-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Admin</label>
                    <select name="admin_id" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 bg-white">
                        <option value="">Tous</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" {{ request('admin_id') == $admin->id ? 'selected' : '' }}>
                                {{ $admin->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Action</label>
                    <select name="action_type" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 bg-white">
                        <option value="">Toutes</option>
                        <option value="create" {{ request('action_type') == 'create' ? 'selected' : '' }}>Création</option>
                        <option value="update" {{ request('action_type') == 'update' ? 'selected' : '' }}>Modification</option>
                        <option value="delete" {{ request('action_type') == 'delete' ? 'selected' : '' }}>Suppression</option>
                        <option value="approve" {{ request('action_type') == 'approve' ? 'selected' : '' }}>Approbation</option>
                        <option value="reject" {{ request('action_type') == 'reject' ? 'selected' : '' }}>Rejet</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Ressource</label>
                    <select name="resource_type" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 bg-white">
                        <option value="">Toutes</option>
                        <option value="product" {{ request('resource_type') == 'product' ? 'selected' : '' }}>Produit</option>
                        <option value="customer" {{ request('resource_type') == 'customer' ? 'selected' : '' }}>Client</option>
                        <option value="order" {{ request('resource_type') == 'order' ? 'selected' : '' }}>Commande</option>
                        <option value="category" {{ request('resource_type') == 'category' ? 'selected' : '' }}>Catégorie</option>
                        <option value="admin" {{ request('resource_type') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Date début</label>
                    <input 
                        type="date" 
                        name="date_from" 
                        value="{{ request('date_from') }}" 
                        class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Date fin</label>
                    <input 
                        type="date" 
                        name="date_to" 
                        value="{{ request('date_to') }}" 
                        class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                    >
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg hover:bg-primary-700 transition-all duration-200 font-medium shadow-sm hover:shadow-md w-full">
                        Filtrer
                    </button>
                    <a href="{{ route('admin.logs.index') }}" class="px-6 py-2.5 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition-all duration-200 font-medium whitespace-nowrap">
                        Réinitialiser
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Table des logs -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-neutral-200">
        @if($logs->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-neutral-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Date & Heure</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Admin</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Action</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Ressource</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Description</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">IP & Localisation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach($logs as $log)
                            <tr class="hover:bg-neutral-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <p class="font-semibold text-neutral-900">{{ $log->created_at->format('d/m/Y') }}</p>
                                        <p class="text-neutral-500">{{ $log->created_at->format('H:i:s') }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                            <span class="text-primary-600 font-bold text-xs">{{ strtoupper(substr($log->admin_name, 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-neutral-900 text-sm">{{ $log->admin_name }}</p>
                                            @if($log->admin)
                                                <p class="text-xs text-neutral-500">{{ $log->admin->email }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                        @if($log->action_type == 'create') bg-green-100 text-green-700
                                        @elseif($log->action_type == 'update') bg-blue-100 text-blue-700
                                        @elseif($log->action_type == 'delete') bg-red-100 text-red-700
                                        @elseif($log->action_type == 'approve') bg-emerald-100 text-emerald-700
                                        @elseif($log->action_type == 'reject') bg-orange-100 text-orange-700
                                        @else bg-neutral-100 text-neutral-700
                                        @endif">
                                        {{ $log->action_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <p class="font-semibold text-neutral-900">{{ $log->resource_label }}</p>
                                        @if($log->resource_name)
                                            <p class="text-neutral-500 text-xs">{{ $log->resource_name }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-neutral-700 max-w-md">
                                        <p>{{ $log->description }}</p>
                                        @if($log->changes && count($log->changes) > 0)
                                            <details class="mt-2">
                                                <summary class="text-xs text-primary-600 cursor-pointer hover:text-primary-700">Voir les changements</summary>
                                                <div class="mt-2 p-2 bg-neutral-50 rounded text-xs">
                                                    @foreach($log->changes as $field => $change)
                                                        <p class="mb-1">
                                                            <span class="font-semibold">{{ $field }}:</span>
                                                            <span class="text-red-600">{{ $change['old'] ?? 'N/A' }}</span>
                                                            <span>→</span>
                                                            <span class="text-green-600">{{ $change['new'] ?? 'N/A' }}</span>
                                                        </p>
                                                    @endforeach
                                                </div>
                                            </details>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <p class="font-mono text-neutral-700">{{ $log->ip_address }}</p>
                                        <p class="text-xs text-neutral-500 mt-1">{{ $log->location ?? 'Localisation inconnue' }}</p>
                                        @if($log->user_agent)
                                            <p class="text-xs text-neutral-400 mt-1 truncate max-w-xs" title="{{ $log->user_agent }}">
                                                {{ Str::limit($log->user_agent, 50) }}
                                            </p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-neutral-200">
                {{ $logs->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-neutral-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucun log</h3>
                <p class="text-neutral-600">Aucun log ne correspond à vos critères de recherche.</p>
            </div>
        @endif
    </div>
</div>
@endsection


