<?php

namespace App\Enums;

/** work_orders.review_status (plain string column): the City's check of the crew's proof photo. */
enum ReviewStatus: string
{
    case None = 'none';
    case Submitted = 'submitted';
    case Approved = 'approved';
    case Rejected = 'rejected';

    /**
     * Review states in which the crew can still act (submit proof or flag a problem).
     * Includes null for rows created before the column had a default.
     *
     * @return list<string|null>
     */
    public static function crewActionableValues(): array
    {
        return [null, self::None->value, self::Rejected->value];
    }
}
