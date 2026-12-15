<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $email = Str::lower(trim($validated['email']));
        $subject = $validated['subject'];
        $message = trim($validated['message']);
        $duplicateHash = ContactMessage::duplicateHash($email, $subject, $message);
        $duplicateWindow = intdiv(now()->timestamp, 600);

        $attributes = [
            'sender_name' => trim($validated['name']),
            'email' => $email,
            'student_type' => $validated['student_type'],
            'id_number' => isset($validated['id_number']) ? trim($validated['id_number']) : null,
            'year_level' => isset($validated['year_level']) ? trim($validated['year_level']) : null,
            'course' => isset($validated['course']) ? trim($validated['course']) : null,
            'subject' => $subject,
            'message' => $message,
            'duplicate_hash' => $duplicateHash,
            'duplicate_window' => $duplicateWindow,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent() ?: null,
        ];

        try {
            return Cache::lock('contact-message:'.$duplicateHash, 10)->block(5, function () use ($attributes, $duplicateHash): RedirectResponse {
                $recentDuplicate = ContactMessage::query()
                    ->where('duplicate_hash', $duplicateHash)
                    ->where('created_at', '>=', now()->subMinutes(10))
                    ->exists();

                if ($recentDuplicate) {
                    return $this->duplicateResponse();
                }

                try {
                    ContactMessage::create($attributes);
                } catch (UniqueConstraintViolationException) {
                    return $this->duplicateResponse();
                }

                return redirect()->route('home', ['tab' => 'about-contact'])
                    ->with('contact_success', 'Thank you! Your inquiry has been received. We will send our response to the email address you provided.');
            });
        } catch (LockTimeoutException) {
            return $this->duplicateResponse();
        }
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $sort = $request->string('sort')->toString();

        if (! in_array($status, ['all', 'unread', 'read', 'archived'], true)) {
            $status = 'all';
        }

        if (! in_array($sort, ['newest', 'oldest'], true)) {
            $sort = 'newest';
        }

        $query = ContactMessage::query();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('sender_name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('subject', 'like', '%'.$search.'%')
                    ->orWhere('message', 'like', '%'.$search.'%');
            });
        }

        if ($status === 'unread') {
            $query->whereNull('read_at')->whereNull('archived_at');
        } elseif ($status === 'read') {
            $query->whereNotNull('read_at')->whereNull('archived_at');
        } elseif ($status === 'archived') {
            $query->whereNotNull('archived_at');
        }

        $direction = $sort === 'oldest' ? 'asc' : 'desc';
        $messages = $query
            ->orderBy('created_at', $direction)
            ->orderBy('id', $direction)
            ->paginate(15)
            ->withQueryString();

        return view('admin.contact-messages.index', [
            'messages' => $messages,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        if ($contactMessage->read_at === null) {
            $contactMessage->update(['read_at' => now()]);
        }

        return view('admin.contact-messages.show', ['contactMessage' => $contactMessage]);
    }

    public function update(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:read,unread,archive,unarchive'],
        ]);

        [$attributes, $message] = match ($validated['status']) {
            'read' => [['read_at' => now()], 'Contact message marked as read.'],
            'unread' => [['read_at' => null], 'Contact message marked as unread.'],
            'archive' => [['archived_at' => now()], 'Contact message archived.'],
            'unarchive' => [['archived_at' => null], 'Contact message restored.'],
        };

        $contactMessage->update($attributes);

        if ($validated['status'] === 'unread') {
            return redirect()->route('admin.contact-messages.index')->with('success', $message);
        }

        return back()->with('success', $message);
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()->route('admin.contact-messages.index')
            ->with('success', 'Contact message deleted.');
    }

    private function duplicateResponse(): RedirectResponse
    {
        return redirect()->route('home', ['tab' => 'about-contact'])
            ->withErrors([
                'message' => 'This message was already submitted recently. Please wait before sending it again.',
            ])
            ->withInput();
    }
}
