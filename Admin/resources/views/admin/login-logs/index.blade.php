@extends('admin.layouts.app')

@section('title', 'Logs de Connexion - Admin Senrecolte')
@section('page-title', 'Logs de Connexion')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-md p-6 border border-neutral-200">
        <form method="GET" action="{{ route('admin.login-logs.index') }}" id="search-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Recherche</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Email, IP, lieu, utilisateur..." autocomplete="off" class="w-full pl-10 pr-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                        <svg class="w-5 h-5 text-neutral-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Statut</label>
                    <select name="status" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 bg-white">
                        <option value="">Tous</option>
                        <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Réussi</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échoué</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Rôle</label>
                    <select name="role" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 bg-white">
                        <option value="">Tous</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="producer" {{ request('role') == 'producer' ? 'selected' : '' }}>Producteur</option>
                        <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Client</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg hover:bg-primary-700 transition-all duration-200 font-medium shadow-sm hover:shadow-md">Filtrer</button>
                <a href="{{ route('admin.login-logs.index') }}" class="px-6 py-2.5 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition-all duration-200 font-medium">Réinitialiser</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-neutral-200" id="results-container">
        @if($logs->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-neutral-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Utilisateur</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">IP</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Lieu</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Statut</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach($logs as $log)
                            <tr class="hover:bg-neutral-50 transition-colors">
                                <td class="px-6 py-4">
                                    @if($log->user)
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                                <span class="text-primary-600 font-bold text-xs">{{ strtoupper(substr($log->user->name, 0, 1)) }}</span>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-neutral-900 text-sm">{{ $log->user->name }}</p>
                                                <p class="text-xs text-neutral-500">{{ ucfirst($log->user->role) }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-neutral-500">Anonyme</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-700">{{ $log->email }}</td>
                                <td class="px-6 py-4 text-sm text-neutral-700 font-mono">{{ $log->ip_address }}</td>
                                <td class="px-6 py-4 text-sm text-neutral-700">{{ $log->location ?? 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $log->status == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $log->status == 'success' ? 'Réussi' : 'Échoué' }}
                                    </span>
                                    @if($log->failure_reason)
                                        <p class="text-xs text-red-600 mt-1">{{ $log->failure_reason }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-600">{{ $log->logged_in_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-neutral-200" id="pagination-container">{{ $logs->links() }}</div>
        @else
            <div class="text-center py-12">
                <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucun log</h3>
                <p class="text-neutral-600">Aucun log ne correspond à vos critères de recherche.</p>
            </div>
        @endif
    </div>
</div>

@endsection

