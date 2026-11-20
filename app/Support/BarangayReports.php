<?php

namespace App\Support;

use App\Models\Report;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * The barangay report queue and its CSV export share one query: one barangay's reports, narrowed by a
 * status tab (Report::STREAM_FILTERS or a status), a search word and a hazard category.
 */
class BarangayReports
{
    /**
     * Reads ?q= and ?category= from the request. Unknown categories are ignored.
     *
     * @return array{q: ?string, category: ?string}
     */
    public static function criteria(Request $request): array
    {
        $q = trim((string) $request->query('q', ''));
        $category = $request->query('category');

        return [
            'q' => $q === '' ? null : mb_substr($q, 0, 80),
            'category' => is_string($category) && array_key_exists($category, Report::CATEGORIES) ? $category : null,
        ];
    }

    /**
     * @param  array{q: ?string, category: ?string}  $criteria
     * @return Builder<Report>
     */
    public static function query(string $barangay, ?string $filter, array $criteria): Builder
    {
        return Report::query()
            ->where('barangay', $barangay)
            ->streamFilter($filter)
            ->when($criteria['category'], fn (Builder $query, string $category) => $query->where('category', $category))
            ->when($criteria['q'], function (Builder $query, string $q) {
                $like = '%'.addcslashes($q, '%_\\').'%';

                $query->where(fn (Builder $any) => $any
                    ->where('reference_code', 'like', $like)
                    ->orWhere('location_details', 'like', $like)
                    ->orWhere('landmark', 'like', $like)
                    ->orWhere('asset_tag', 'like', $like)
                    ->orWhere('description', 'like', $like));
            });
    }
}
