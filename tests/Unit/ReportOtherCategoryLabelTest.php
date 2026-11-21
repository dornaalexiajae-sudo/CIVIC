<?php

namespace Tests\Unit;

use App\Models\Report;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ReportOtherCategoryLabelTest extends TestCase
{
    private function report(string $category, ?string $description): Report
    {
        $report = new Report;
        $report->setRawAttributes(array_filter(
            ['category' => $category, 'description' => $description],
            fn ($value) => $value !== null,
        ));

        return $report;
    }

    public function test_other_report_shows_the_reporters_own_words(): void
    {
        $report = $this->report('other', 'leaning electric post near the school gate. It might fall soon.');

        $this->assertSame('Leaning electric post near the school gate', $report->category_label);
        $this->assertSame('Other hazard or concern', $report->category_name);
    }

    public function test_long_description_is_cut_to_a_short_title(): void
    {
        $report = $this->report('other', 'broken water pipe is leaking onto the road beside the public market and flooding the whole sidewalk every morning');

        $this->assertLessThanOrEqual(Report::OTHER_TITLE_LIMIT + 1, mb_strlen($report->category_label));
        $this->assertStringEndsWith('…', $report->category_label);
    }

    /** @return array<string, array{0: ?string}> */
    public static function unusableDescriptions(): array
    {
        return [
            'keyboard mashing' => ['asdfgh qwerty zxcvb'],
            'too few words' => ['pothole'],
            'rude words' => ['this stupid gago pole is leaning'],
            'a link' => ['see https://example.com for the broken pole'],
            'not loaded' => [null],
        ];
    }

    #[DataProvider('unusableDescriptions')]
    public function test_other_report_falls_back_when_the_text_is_not_valid(?string $description): void
    {
        $this->assertSame('Other hazard or concern', $this->report('other', $description)->category_label);
    }

    public function test_other_categories_keep_their_fixed_names(): void
    {
        $report = $this->report('streetlight', 'leaning electric post near the school gate');

        $this->assertSame('Broken streetlight', $report->category_label);
    }
}
