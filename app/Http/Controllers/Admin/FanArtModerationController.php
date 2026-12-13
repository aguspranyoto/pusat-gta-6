<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ModerationStatus;
use App\Http\Controllers\Controller;
use App\Models\FanArt;
use App\Services\LiteSpeedPurgeService;
use App\Services\ReputationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FanArtModerationController extends Controller
{
    public function index(Request $request): View
    {
        $status = ModerationStatus::tryFrom((string) $request->query('status', 'pending')) ?? ModerationStatus::Pending;

        $fanArts = FanArt::query()
            ->where('status', $status)
            ->with(['user:id,name,username', 'approver:id,name'])
            ->orderBy('created_at', $status === ModerationStatus::Pending ? 'asc' : 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.fan-arts.index', [
            'fanArts' => $fanArts,
            'activeStatus' => $status,
        ]);
    }

    public function approve(
        Request $request,
        FanArt $fanArt,
        ReputationService $reputation,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        DB::transaction(function () use ($request, $fanArt, $reputation): void {
            $wasApproved = $fanArt->status === ModerationStatus::Approved;

            $fanArt->forceFill([
                'status' => ModerationStatus::Approved,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'rejection_reason' => null,
            ])->save();

            if (! $wasApproved) {
                $reputation->award($fanArt->user_id, ReputationService::POINTS_FAN_ART_APPROVED);
            }
        });

        $purge->forgetAppCaches('home.popular_fan_arts');
        $purge->purgeTags(['home', 'module_gallery']);

        return back()->with('success', "Karya \"{$fanArt->title}\" disetujui (+15 pts ke kreator).");
    }

    public function reject(Request $request, FanArt $fanArt, LiteSpeedPurgeService $purge): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:6', 'max:300'],
        ]);

        $fanArt->forceFill([
            'status' => ModerationStatus::Rejected,
            'approved_by' => $request->user()->id,
            'rejection_reason' => trim($validated['rejection_reason']),
        ])->save();

        $purge->forgetAppCaches('home.popular_fan_arts');
        $purge->purgeTags(['home', 'module_gallery']);

        return back()->with('success', "Karya \"{$fanArt->title}\" ditolak.");
    }
}
