@extends('layouts.employee')

@section('title', 'Bestellingen')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">📦 Bestellingen</h1>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Klant</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Winkel</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Totaal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Datum</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acties</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">#{{ $order->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800">{{ $order->customer_name }}</div>
                        <div class="text-sm text-gray-500">{{ $order->customer_email }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        @if($order->store)
                            {{ $order->store->name }} - {{ $order->store->city }}
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-semibold">€{{ number_format($order->total, 2, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                               ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ $order->status === 'completed' ? 'Voltooid' : 
                               ($order->status === 'pending' ? 'In afwachting' : 'In behandeling') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('d-m-Y H:i') }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('employee.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            Bekijken
                        </a>
                        <form action="{{ route('employee.orders.toggle-status', $order) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-green-600 hover:text-green-800 font-medium">
                                @if($order->status === 'pending')
                                    → In behandeling
                                @elseif($order->status === 'processing')
                                    → Voltooid
                                @else
                                    → In afwachting
                                @endif
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        Geen bestellingen gevonden
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
