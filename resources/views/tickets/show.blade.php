
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Ticket Details #{{ $ticket->id }}
            </h2>

            <a href="{{ route('dashboard') }}"
               class="text-blue-600 hover:text-blue-800 underline">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Original Customer Inquiry --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Original Customer Inquiry
                </h3>

                <div class="space-y-3 text-gray-700">
                    <p>
                        <strong>Customer Name:</strong>
                        {{ $ticket->customer_name }}
                    </p>

                    <p>
                        <strong>Email:</strong>
                        {{ $ticket->email }}
                    </p>

                    <p>
                        <strong>Event Type:</strong>
                        {{ $ticket->event_type }}
                    </p>

                    <p>
                        <strong>Submitted:</strong>
                        {{ $ticket->created_at->format('d M Y, h:i A') }}
                    </p>

                    <div class="border-t pt-4 mt-4">
                        <strong>Message:</strong>

                        <p class="mt-2 whitespace-pre-line">
                            {{ $ticket->message }}
                        </p>
                    </div>
                </div>
                         </div>

            {{-- Ticket Status Management --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Manage Ticket Status
                </h3>

                <form method="POST"
                      action="{{ route('tickets.status.update', $ticket->id) }}">

                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status"
                               class="block text-sm font-medium text-gray-700 mb-2">
                            Ticket Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="Open"
                                {{ $ticket->status === 'Open' ? 'selected' : '' }}>
                                Open
                            </option>

                            <option value="In Progress"
                                {{ $ticket->status === 'In Progress' ? 'selected' : '' }}>
                                In Progress
                            </option>

                            <option value="Closed"
                                {{ $ticket->status === 'Closed' ? 'selected' : '' }}>
                                Closed
                            </option>

                        </select>

                        @error('status')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mt-4">
                       <button type="submit"
    class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-6 rounded shadow">
    Update Status
</button>
                    </div>

                </form>

            </div>

            {{-- Staff Replies --}}
<div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Conversation History
                </h3>

                @forelse ($ticket->replies as $reply)
                    <div class="border-l-4 border-blue-500 bg-gray-50 p-4 mb-4 rounded">

                        <p class="text-gray-800 whitespace-pre-line">
                            {{ $reply->body }}
                        </p>

                        <p class="text-sm text-gray-500 mt-3">
                            {{ $reply->created_at->format('d M Y, h:i A') }}
                        </p>

                    </div>
                @empty
                    <p class="text-gray-500">
                        No staff replies yet.
                    </p>
                @endforelse

            </div>

            {{-- Add New Reply --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Add Staff Reply
                </h3>

                <form method="POST"
                      action="{{ route('tickets.replies.store', $ticket->id) }}">

                    @csrf

                    <div>
                        <label for="body"
                               class="block text-sm font-medium text-gray-700 mb-2">
                            Your Reply
                        </label>

                        <textarea
                            id="body"
                            name="body"
                            rows="5"
                            required
                            maxlength="2000"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Write your reply here...">{{ old('body') }}</textarea>

                        @error('body')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded">
                            Send Reply
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
