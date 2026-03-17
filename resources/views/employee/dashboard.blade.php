@extends('layouts.employee')

@section('title', 'Dashboard')

@section('content')
<div class="flex gap-8">
    <!-- Sidebar -->
    <div class="w-64 flex-shrink-0">
        <div class="bg-jumbo-card rounded-xl border border-gray-800 p-4">
            <h3 class="font-bold text-white mb-4 flex items-center justify-between">
                Snelle Acties
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </h3>
            <div class="space-y-2">
                <a href="{{ route('employee.products.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-jumbo-yellow transition">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Nieuw Product
                </a>
                <a href="{{ route('employee.categories.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-jumbo-yellow transition">
                    <svg class="w-5 h-5 text-jumbo-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                    Nieuwe Categorie
                </a>
                <a href="{{ route('employee.discounts.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-jumbo-yellow transition">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    Nieuwe Korting
                </a>
                <a href="{{ route('employee.orders.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-jumbo-yellow transition">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Bestellingen
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-white">Dashboard</h1>
            <p class="text-gray-500">Welkom terug, {{ Auth::user()->name }}!</p>
        </div>

        <!-- Stats Cards - Horizontal scroll like categories -->
        <div class="flex gap-4 mb-8 overflow-x-auto pb-2">
            <a href="{{ route('employee.products.index') }}" class="flex-shrink-0 bg-jumbo-card rounded-xl border border-gray-800 p-6 hover:border-jumbo-yellow/50 transition min-w-[180px] group">
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-orange-500/10 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ $stats['products'] }}</p>
                    <p class="text-gray-500 text-sm">Producten</p>
                </div>
            </a>

            <a href="{{ route('employee.categories.index') }}" class="flex-shrink-0 bg-jumbo-card rounded-xl border border-gray-800 p-6 hover:border-jumbo-yellow/50 transition min-w-[180px] group">
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-jumbo-yellow/10 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-jumbo-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ $stats['categories'] }}</p>
                    <p class="text-gray-500 text-sm">Categorieen</p>
                </div>
            </a>

            <a href="{{ route('employee.orders.index') }}" class="flex-shrink-0 bg-jumbo-card rounded-xl border border-gray-800 p-6 hover:border-jumbo-yellow/50 transition min-w-[180px] group">
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-blue-500/10 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ $stats['orders'] }}</p>
                    <p class="text-gray-500 text-sm">Bestellingen</p>
                </div>
            </a>

            <a href="{{ route('employee.orders.index', ['status' => 'pending']) }}" class="flex-shrink-0 bg-jumbo-card rounded-xl border border-gray-800 p-6 hover:border-red-500/50 transition min-w-[180px] group">
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-red-500/10 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-3xl font-bold text-jumbo-yellow">{{ $stats['pending_orders'] }}</p>
                    <p class="text-gray-500 text-sm">In afwachting</p>
                </div>
            </a>
        </div>

        <!-- Section Title -->
        <h2 class="text-xl font-bold text-white mb-4">Recente Bestellingen</h2>

        <!-- Recent Orders Table -->
        <div class="bg-jumbo-card rounded-xl border border-gray-800 overflow-hidden">
            @if($recentOrders->count() > 0)
                <table class="w-full">
                    <thead class="bg-gray-900/50 border-b border-gray-800">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Klant</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Totaal</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Datum</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actie</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($recentOrders as $order)
                            <tr class="hover:bg-gray-800/50 transition">
                                <td class="px-6 py-4 font-medium text-white">#{{ $order->id }}</td>
                                <td class="px-6 py-4 text-gray-300">{{ $order->customer_name }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-white">{{ number_format(floor($order->total), 0) }}</span><span class="text-sm text-gray-400">,{{ str_pad(($order->total * 100) % 100, 2, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($order->status === 'completed')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400 border border-green-500/30">
                                            Voltooid
                                        </span>
                                    @elseif($order->status === 'pending')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">
                                            In afwachting
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                            In behandeling
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-400">{{ $order->created_at->format('d-m-Y H:i') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('employee.orders.show', $order) }}" class="text-jumbo-yellow hover:text-yellow-300 transition text-sm font-medium">
                                        Bekijk
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <p class="text-gray-500">Nog geen bestellingen</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection