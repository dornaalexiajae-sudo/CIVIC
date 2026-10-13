<?php

namespace App\Http\Controllers;

use App\Models\ReportUpdate;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TechController extends Controller
{
    public function index(Request $request)
    {
        $unit = $request->user()->unit;

        // This crew's open jobs, plus anything submitted today
        $all = WorkOrder::with('report')
            ->where('unit', $unit)
            ->where(function ($q) {
                $q->whereIn('status', ['assigned', 'in_progress'])
                  ->orWhereDate('proof_submitted_at', today());
            })
            ->get();

        $open = $all->filter(fn ($wo) =>
            in_array($wo->status, ['assigned', 'in_progress'], true)
            && $wo->review_status !== 'approved'
        );

        // Jobs the crew still has to act on (not yet waiting on admin)
        // Order: redo first, then normal jobs, then blocked ones, oldest first within each
        $todo = $open
            ->filter(fn ($wo) => in_array($wo->review_status, [null, 'none', 'rejected'], true))
            ->sortBy(function ($wo) {
                $blocked = $wo->blocked_at && $wo->review_status !== 'rejected';
                $rank = $wo->review_status === 'rejected' ? 0 : ($blocked ? 2 : 1);
                return $rank * 10_000_000_000 + $wo->created_at->timestamp;
            })
            ->values();

        $recent = $all
            ->filter(fn ($wo) => $wo->proof_submitted_at?->isToday())
            ->sortByDesc('proof_submitted_at')
            ->values();

        return view('tech', [
            'active' => $todo->first(),
            'queue'  => $todo->slice(1)->values(),
            'recent' => $recent,
            'zone'   => $todo->pluck('report.barangay')->filter()->unique()->values(),
            'stats'  => [
                'assigned'    => $open->count(),
                'in_progress' => $todo->count(),
                'completed'   => $recent->where('review_status', 'approved')->count(),
                'pending'     => $open->where('review_status', 'submitted')->count(),
            ],
        ]);
    }

    public function submitProof(Request $request, WorkOrder $workOrder)
    {
        abort_unless($workOrder->unit === $request->user()->unit, 403);
        abort_unless(in_array($workOrder->review_status, ['none', 'rejected'], true), 422, 'Proof already submitted.');

        $data = $request->validate([
            'proof_photo'  => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'action_taken' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $path = $request->file('proof_photo')->store('proofs/' . now()->format('Y/m'), 'public');

        DB::transaction(function () use ($request, $workOrder, $data, $path) {
            $oldPhoto = $workOrder->proof_photo_path;

            $workOrder->update([
                'proof_photo_path'   => $path,
                'field_log'          => $data['action_taken'],
                'proof_submitted_at' => now(),
                'review_status'      => 'submitted',
                'status'             => 'in_progress',
                'blocked_at'         => null,   // a submitted job is no longer blocked
                'blocked_reason'     => null,
                'blocked_note'       => null,
            ]);

            ReportUpdate::create([
                'report_id'  => $workOrder->report_id,
                'user_id'    => $request->user()->id,
                'old_status' => 'in_progress',
                'new_status' => 'in_progress',
                'note'       => 'Proof of work submitted by ' . $request->user()->unit . '.',
            ]);

            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        });

        return redirect()->route('tech.dashboard')
            ->with('success', 'Proof submitted. The admin will review it shortly.');
    }

    public function block(Request $request, WorkOrder $workOrder)
    {
        abort_unless($workOrder->unit === $request->user()->unit, 403);
        abort_unless(in_array($workOrder->review_status, [null, 'none', 'rejected'], true), 422, 'This job is already submitted.');

        $data = $request->validate([
            'block_reason' => ['required', 'in:' . implode(',', array_keys(WorkOrder::BLOCK_REASONS))],
            'block_note'   => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $workOrder, $data) {
            $workOrder->update([
                'blocked_at'     => now(),
                'blocked_reason' => $data['block_reason'],
                'blocked_note'   => $data['block_note'] ?? null,
            ]);

            ReportUpdate::create([
                'report_id'  => $workOrder->report_id,
                'user_id'    => $request->user()->id,
                'old_status' => $workOrder->status,
                'new_status' => $workOrder->status,
                'note'       => 'Blocker reported by ' . $request->user()->unit . ': '
                                . WorkOrder::BLOCK_REASONS[$data['block_reason']],
            ]);
        });

        return redirect()->route('tech.dashboard')->with('success', 'Ticket escalated to admin.');
    }
}