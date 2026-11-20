<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Rules\ReadableText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StaffTextValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function randomLetters(): array
    {
        return [
            'keyboard mash' => ['asdfgh jklqwe'],
            'consonant run' => ['sdfghjk xcvbnm'],
            'no vowels' => ['brrrt pprst'],
            'one letter repeated' => ['aaaaaaa bbbbbb'],
            'single word' => ['xyz'],
            'mostly symbols' => ['!!! ??? ### 123 hi ok'],
            'placeholder' => ['test test test'],
        ];
    }

    #[DataProvider('randomLetters')]
    public function test_rejection_reason_must_be_real_words(string $reason): void
    {
        $report = Report::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.reject', $report), ['rejection_reason' => $reason])
            ->assertSessionHasErrors('rejection_reason');

        $this->assertSame('pending', $report->fresh()->status);
    }

    #[DataProvider('randomLetters')]
    public function test_crew_instructions_must_be_real_words(string $note): void
    {
        $report = Report::factory()->status('in_review')->create();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.dispatch', $report), [
                'assigned_unit' => 'Road Repair Team',
                'scheduled_for' => now()->toDateString(),
                'note' => $note,
            ])
            ->assertSessionHasErrors('note');

        $this->assertSame('in_review', $report->fresh()->status);
    }

    public function test_short_real_reasons_and_instructions_are_accepted(): void
    {
        $pending = Report::factory()->create();
        $verified = Report::factory()->status('in_review')->create();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.reject', $pending), ['rejection_reason' => 'Outside Panabo City'])
            ->assertSessionHasNoErrors();
        $this->assertSame('rejected', $pending->fresh()->status);

        $this->actingAs($this->admin)
            ->post(route('admin.reports.dispatch', $verified), [
                'assigned_unit' => 'Road Repair Team',
                'scheduled_for' => now()->toDateString(),
                'note' => 'Bring a ladder, pole is near the chapel.',
            ])
            ->assertSessionHasNoErrors();
        $this->assertSame('in_progress', $verified->fresh()->status);
    }

    public function test_filipino_instructions_and_an_empty_note_are_accepted(): void
    {
        $report = Report::factory()->status('in_review')->create();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.dispatch', $report), [
                'assigned_unit' => 'Road Repair Team',
                'scheduled_for' => now()->toDateString(),
                'note' => 'Malapit sa kapilya, magdala ng hagdan.',
            ])
            ->assertSessionHasNoErrors();

        $other = Report::factory()->status('in_review')->create();
        $this->actingAs($this->admin)
            ->post(route('admin.reports.dispatch', $other), [
                'assigned_unit' => 'Road Repair Team',
                'scheduled_for' => now()->toDateString(),
                'note' => '',
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_barangay_officials_get_the_same_check(): void
    {
        $official = User::factory()->create(['role' => 'barangay', 'barangay' => 'Cacao', 'is_active' => true]);
        $report = Report::factory()->create(['barangay' => 'Cacao']);

        $this->actingAs($official)
            ->post(route('barangay.reports.reject', $report), ['rejection_reason' => 'qwrtyp zxcvbn'])
            ->assertSessionHasErrors(['rejection_reason' => ReadableText::MESSAGES['gibberish']]);
    }
}
