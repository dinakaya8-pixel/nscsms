@extends('layouts.admin')

@section('title', 'Contact Message | NSC-SMS')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('admin.contact-messages.index') }}" class="text-sm font-semibold text-[#0b381b] hover:underline">&larr; Back to contact messages</a>
                <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $contactMessage->sender_name }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ $contactMessage->email }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <form action="{{ route('admin.contact-messages.update', $contactMessage) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $contactMessage->read_at ? 'unread' : 'read' }}">
                    <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        {{ $contactMessage->read_at ? 'Mark unread' : 'Mark read' }}
                    </button>
                </form>

                <form action="{{ route('admin.contact-messages.update', $contactMessage) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $contactMessage->archived_at ? 'unarchive' : 'archive' }}">
                    <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        {{ $contactMessage->archived_at ? 'Restore' : 'Archive' }}
                    </button>
                </form>

                <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST" onsubmit="return confirm('Delete this contact message?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_280px]">
            <section>
                <div class="mb-5 rounded-xl bg-slate-50 p-5">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Topic</div>
                    <div class="mt-2 text-lg font-semibold text-slate-900">{{ ucfirst(str_replace('-', ' ', $contactMessage->subject)) }}</div>
                </div>

                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Message</div>
                    <div class="mt-3 whitespace-pre-wrap rounded-xl border border-slate-200 p-5 text-sm leading-7 text-slate-800">{{ $contactMessage->message }}</div>
                </div>
            </section>

            <aside class="space-y-5 rounded-xl border border-slate-200 p-5">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Status</div>
                    <div class="mt-2">
                        @if($contactMessage->archived_at)
                            <span class="rounded-full bg-slate-200 px-3 py-1 text-xs font-semibold text-slate-700">Archived</span>
                        @elseif($contactMessage->read_at)
                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">Read</span>
                        @else
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">Unread</span>
                        @endif
                    </div>
                </div>

                <dl class="space-y-4 text-sm">
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Received</dt>
                        <dd class="mt-1 text-slate-800">{{ $contactMessage->created_at->format('M j, Y g:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">ID Number</dt>
                        <dd class="mt-1 text-slate-800">{{ $contactMessage->id_number ?: 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Student Type</dt>
                        <dd class="mt-1 text-slate-800">
                            @if($contactMessage->student_type === 'basic_education')
                                Basic Education
                            @elseif($contactMessage->student_type === 'prospective')
                                Prospective Student / Guest
                            @else
                                College
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Grade / Year Level</dt>
                        <dd class="mt-1 text-slate-800">{{ $contactMessage->year_level ?: 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Course / Academic Track</dt>
                        <dd class="mt-1 text-slate-800">{{ $contactMessage->course ?: 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">IP Address</dt>
                        <dd class="mt-1 break-all text-slate-800">{{ $contactMessage->ip_address ?: 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">User Agent</dt>
                        <dd class="mt-1 break-all text-slate-800">{{ $contactMessage->user_agent ?: 'N/A' }}</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </div>
@endsection
