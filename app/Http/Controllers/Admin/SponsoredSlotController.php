<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSponsoredSlotRequest;
use App\Models\SponsoredSlot;
use App\Services\LiteSpeedPurgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SponsoredSlotController extends Controller
{
    public function index(): View
    {
        $slots = SponsoredSlot::query()->latest()->paginate(20);

        return view('admin.sponsored-slots.index', [
            'slots' => $slots,
        ]);
    }

    public function create(): View
    {
        return view('admin.sponsored-slots.form', [
            'slotItem' => null,
        ]);
    }

    public function store(StoreSponsoredSlotRequest $request, LiteSpeedPurgeService $purge): RedirectResponse
    {
        $validated = $request->validated();

        SponsoredSlot::query()->create([
            ...$validated,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        $purge->forgetAppCaches('sponsored.active_slots');
        $purge->purgeTags(['home', 'module_articles', 'module_forum']);

        return redirect()->route('admin.sponsored-slots.index')->with('success', 'Slot sponsor/afiliasi berhasil dibuat.');
    }

    public function edit(SponsoredSlot $sponsoredSlot): View
    {
        return view('admin.sponsored-slots.form', [
            'slotItem' => $sponsoredSlot,
        ]);
    }

    public function update(
        StoreSponsoredSlotRequest $request,
        SponsoredSlot $sponsoredSlot,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $validated = $request->validated();

        $sponsoredSlot->update([
            ...$validated,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        $purge->forgetAppCaches('sponsored.active_slots');
        $purge->purgeTags(['home', 'module_articles', 'module_forum']);

        return redirect()->route('admin.sponsored-slots.index')->with('success', 'Slot sponsor/afiliasi diperbarui.');
    }

    public function destroy(SponsoredSlot $sponsoredSlot, LiteSpeedPurgeService $purge): RedirectResponse
    {
        $sponsoredSlot->delete();

        $purge->forgetAppCaches('sponsored.active_slots');
        $purge->purgeTags(['home', 'module_articles', 'module_forum']);

        return redirect()->route('admin.sponsored-slots.index')->with('success', 'Slot sponsor/afiliasi dihapus.');
    }
}
