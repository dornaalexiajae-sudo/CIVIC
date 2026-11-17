<?php

namespace App\Enums;

/**
 * Report lifecycle: pending -> in_review -> in_progress -> resolved; pending|in_review -> rejected.
 *
 * reports.status stays a plain string column (not cast), so Blade views and public JSON keep
 * comparing strings; PHP code uses these cases (->value) instead of string literals.
 */
enum ReportStatus: string
{
    case Pending = 'pending';
    case InReview = 'in_review';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    /**
     * Statuses that still need work from the City.
     *
     * @return list<string>
     */
    public static function activeValues(): array
    {
        return [self::Pending->value, self::InReview->value, self::InProgress->value];
    }

    /**
     * Statuses a report can still be rejected from (not yet dispatched).
     *
     * @return list<string>
     */
    public static function triageValues(): array
    {
        return [self::Pending->value, self::InReview->value];
    }
}
