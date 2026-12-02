
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Staff Dashboard
            </h2>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded">
                    Logout
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                   {{-- Ticket Summary --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">

    <div class="bg-green-100 border-l-4 border-green-600 p-6 rounded shadow-sm">
        <h3 class="text-sm font-semibold text-green-800">
            Open Tickets
        </h3>
        <p class="text-3xl font-bold text-green-900 mt-2">
            {{ $openTicketsCount }}
        </p>
    </div>

    <div class="bg-gray-100 border-l-4 border-gray-500 p-6 rounded shadow-sm">
        <h3 class="text-sm font-semibold text-gray-700">
            Closed Tickets
        </h3>
        <p class="text-3xl font-bold text-gray-900 mt-2">
            {{ $closedTicketsCount }}
        </p>
    </div>

</div>

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Latest Customer Tickets
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr> 
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
    Ticket ID
</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                                    Name
                                </th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                                    Event Type
                                </th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                                    Date
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($tickets as $ticket)
                                <tr class="{{ $ticket->status === 'Open' && $ticket->created_at->lt(now()->subHours(24)) ? 'border-l-4 border-red-500' : '' }}">
                                    <td class="px-6 py-4 text-sm">
    <a href="{{ route('tickets.show', $ticket->id) }}"
       class="text-blue-600 hover:text-blue-800 underline font-semibold">
        #{{ $ticket->id }}
    </a>
</td>
                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        {{ $ticket->customer_name }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        {{ $ticket->event_type }}
                                    </td>

                                      <td class="px-6 py-4 text-sm">
    @if ($ticket->status === 'Open')
        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800">
            Open
        </span>
    @elseif ($ticket->status === 'In Progress')
        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800">
            In Progress
        </span>
    @elseif ($ticket->status === 'Closed')
        <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-800">
            Closed
        </span>
    @endif
</td>

                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        {{ $ticket->created_at->format('d M Y, h:i A') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        No customer tickets found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p class="mt-4 text-sm text-gray-500">
                    Showing the latest 10 customer tickets.
                </p>

            </div>
        </div>
    </div>
</x-app-layout>