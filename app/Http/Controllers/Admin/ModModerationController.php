<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ModerationStatus;
use App\Http\Controllers\Controller;
use App\Models\Mod;
use App\Services\LiteSpeedPurgeService;
use App\Services\ReputationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ModModerationController extends Controller
{
    public function index(Request $request): View
    {
        $status = ModerationStatus::tryFrom((string) $request->query('status', 'pending')) ?? ModerationStatus::Pending;

        $mods = Mod::query()
            ->where('status', $status)
            ->with(['submitter:id,name,username', 'approver:id,name'])
            ->orderBy('created_at', $status === ModerationStatus::Pending ? 'asc' : 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.mods.index', [
            'mods' => $mods,
            'activeStatus' => $status,
        ]);
    }

    public function approve(
        Request $request,
        Mod $mod,
        ReputationService $reputation,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        DB::transaction(function () use ($request, $mod, $reputation): void {
            $wasApproved = $mod->status === ModerationStatus::Approved;

            $mod->forceFill([
                'status' => ModerationStatus::Approved,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'rejection_reason' => null,
            ])->save();

            if (! $wasApproved) {
                $reputation->award($mod->submitted_by, ReputationService::POINTS_MOD_APPROVED);
            }
        });

        $purge->forgetAppCaches('home.popular_mods', 'home.stats');
        $purge->purgeTags(['home', 'module_mods']);

        return back()->with('success', "Mod \"{$mod->title}\" disetujui dan tayang publik (+25 pts ke pengaju).");
    }

    public function reject(Request $request, Mod $mod, LiteSpeedPurgeService $purge): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:6', 'max:300'],
        ]);

        $mod->forceFill([
            'status' => ModerationStatus::Rejected,
            'approved_by' => $request->user()->id,
            'rejection_reason' => trim($validated['rejection_reason']),
        ])->save();

        $purge->forgetAppCaches('home.popular_mods', 'home.stats');
        $purge->purgeTags(['home', 'module_mods']);

        return back()->with('success', "Pengajuan mod \"{$mod->title}\" ditolak dengan alasan tercatat.");
    }
}
