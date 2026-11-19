<?php

namespace App\Enums;

/** work_orders.status (plain string column): what the crew's job is doing. */
enum WorkOrderStatus: string
{
    case Assigned = 'assigned';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /**
     * Jobs a crew still has on its list.
     *
     * @return list<string>
     */
    public static function openValues(): array
    {
        return [self::Assigned->value, self::InProgress->value];
    }

    /**
     * Jobs that are finished one way or another.
     *
     * @return list<string>
     */
    public static function closedValues(): array
    {
        return [self::Completed->value, self::Cancelled->value];
    }
}
