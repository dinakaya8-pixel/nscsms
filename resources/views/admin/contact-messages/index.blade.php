@extends('layouts.admin')

@section('title', 'Contact Messages | NSC-SMS')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Contact Messages</h1>
            <p class="mt-1 text-sm text-slate-600">Search, review, and manage inquiries submitted from the public contact form.</p>
        </div>

        <form action="{{ route('admin.contact-messages.index') }}" method="GET" class="mb-6 grid gap-3 md:grid-cols-[1fr_180px_180px_auto]">
            <label class="sr-only" for="contact-search">Search contact messages</label>
            <input
                id="contact-search"
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="Search name, email, topic, or message"
                class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0b381b] focus:outline-none focus:ring-2 focus:ring-[#0b381b]/15"
            >

            <label class="sr-only" for="contact-status">Status</label>
            <select id="contact-status" name="status" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0b381b] focus:outline-none">
                <option value="all" @selected($filters['status'] === 'all')>All messages</option>
                <option value="unread" @selected($filters['status'] === 'unread')>Unread</option>
                <option value="read" @selected($filters['status'] === 'read')>Read</option>
                <option value="archived" @selected($filters['status'] === 'archived')>Archived</option>
            </select>

            <label class="sr-only" for="contact-sort">Sort order</label>
            <select id="contact-sort" name="sort" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0b381b] focus:outline-none">
                <option value="newest" @selected($filters['sort'] === 'newest')>Newest first</option>
                <option value="oldest" @selected($filters['sort'] === 'oldest')>Oldest first</option>
            </select>

            <button type="submit" class="rounded-xl bg-[#0b381b] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">
                Apply
            </button>
        </form>

        @if($messages->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 px-6 py-12 text-center text-sm text-slate-500">
                No contact messages match these filters.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-3 py-3">Sender</th>
                            <th class="px-3 py-3">Topic</th>
                            <th class="px-3 py-3">Message</th>
                            <th class="px-3 py-3">Status</th>
                            <th class="px-3 py-3">Received</th>
                            <th class="px-3 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($messages as $message)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-4">
                                    <div class="font-semibold text-slate-900">{{ $message->sender_name }}</div>
                                    <div class="mt-1 text-xs text-slate-500">{{ $message->email }}</div>
                                </td>
                                <td class="px-3 py-4 text-slate-700">{{ ucfirst(str_replace('-', ' ', $message->subject)) }}</td>
                                <td class="max-w-sm px-3 py-4 text-slate-600">{{ \Illuminate\Support\Str::limit($message->message, 90) }}</td>
                                <td class="px-3 py-4">
                                    @if($message->archived_at)
                                        <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Archived</span>
                                    @elseif($message->read_at)
                                        <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800">Read</span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Unread</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-xs text-slate-500">{{ $message->created_at->format('M j, Y g:i A') }}</td>
                                <td class="px-3 py-4 text-right">
                                    <a href="{{ route('admin.contact-messages.show', $message) }}" class="font-semibold text-[#0b381b] hover:underline">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
@endsection
