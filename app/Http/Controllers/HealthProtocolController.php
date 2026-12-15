<?php

namespace App\Http\Controllers;

use App\Models\HealthProtocol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HealthProtocolController extends Controller
{
    public function save(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'protocols' => ['sometimes', 'array', 'max:50'],
            'protocols.*' => ['required', 'array:title,icon,items'],
            'protocols.*.title' => ['required', 'string', 'max:255'],
            'protocols.*.icon' => ['required', 'string', Rule::in(array_keys(HealthProtocol::ICONS))],
            'protocols.*.items' => ['sometimes', 'array', 'max:50'],
            'protocols.*.items.*' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated): void {
            HealthProtocol::query()->delete();

            foreach (array_values($validated['protocols'] ?? []) as $protocolOrder => $protocolData) {
                $protocol = HealthProtocol::query()->create([
                    'title' => $protocolData['title'],
                    'icon' => $protocolData['icon'],
                    'sort_order' => $protocolOrder,
                ]);

                foreach (array_values($protocolData['items'] ?? []) as $itemOrder => $detail) {
                    $protocol->items()->create([
                        'detail' => $detail,
                        'sort_order' => $itemOrder,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.dashboard', ['section' => 'health-protocols'])
            ->with('success', 'Health protocols saved.');
    }
}
