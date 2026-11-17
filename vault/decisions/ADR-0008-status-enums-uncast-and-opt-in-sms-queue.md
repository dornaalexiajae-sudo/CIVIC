---
date: 2026-11-17
status: accepted
tags: [adr, backend]
---

# ADR-0008: Status enums without casting; SMS queue is opt-in

**Context.** The backend audit (2026-11-17) found ~80 status string literals across `app/` and duplicated
triage logic in the admin and barangay controllers. Separately, SMS used `dispatch()->afterResponse()` with
no retries, while `queue.default` is already `database` and no worker runs in dev or the defense demo.

**Decision.**
- `App\Enums\ReportStatus`, `WorkOrderStatus`, `ReviewStatus` are the single list of states. PHP code uses
  `Case->value`. **The `status` / `review_status` columns are NOT cast to the enums**: ~30 Blade/JS comparisons
  (`=== 'pending'`) and the public JSON compare strings, and casting would break them silently.
  `Report::STATUSES` / `STATUS_LABELS` stay (views read them) but are built from the enum.
- Workflow rules live on the models (`Report::canBeVerified/Rejected/Dispatched/Reassigned`,
  `WorkOrder::isBlocked/acceptsCrewUpdates`, scopes `active/urgentOpen/urgentFirst/blocked/streamFilter`).
- SMS: `config('services.sms.queue')` (`SMS_QUEUE`, default false). Off = send after response, no retry
  (works with no worker). On = queued; `$tries = 3`, `$backoff = [60, 300]`, `failed()` logs. The job only
  throws on a real worker (not `SyncJob`), so the after-response path never errors.

**Rejected.** Casting the columns now (too much untested view churn before defense). Switching SMS straight to
the queue (texts would silently stop without `queue:work`).

**Revisit** after the defense: cast the columns once views compare via the enum or a helper.

← [[NOW]]
