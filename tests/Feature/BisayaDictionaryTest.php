<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Rules\MeaningfulDescription;
use App\Support\BisayaDictionary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BisayaDictionaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function otherReportsInBisaya(): array
    {
        return [
            'pothole' => ['Dakong lubak sa dalan atbang sa eskwelahan', 'road'],
            'doubled word' => ['Daghan lubaklubak sa dalan padulong sa merkado', 'road'],
            'streetlight' => ['Patay ang suga sa poste dapit sa simbahan', 'streetlight'],
            'dark street' => ['Ngitngit kaayo ang dalan sa gabii, wala nay suga', 'streetlight'],
            'drain' => ['Nabarahan ang kanal ug mabaho na', 'drainage'],
            'tree' => ['Natumba ang kahoy ug naputol ang sanga sa dalan', 'tree'],
            'flood' => ['Nabahaan among balay kay kusog kaayo ang bagyo', 'calamity'],
            'inflected' => ['Nilubog ang dalan tungod sa baha', 'calamity'],
            'hole in the road' => ['Dako nga butas sa kalsada, delikado kaayo', 'road'],
            'flickering lamp' => ['Nagkidlap ang lampara sa kanto', 'streetlight'],
            'coconut tree' => ['Nahilig ang lubi ug nahulog ang dahon sa dalan', 'tree'],
            'manhole overflow' => ['Nag-awas ang tubig sa manhole', 'drainage'],
            'landslide' => ['Nahugno ang yuta ug nagbakwit ang mga tawo', 'calamity'],
        ];
    }

    #[DataProvider('otherReportsInBisaya')]
    public function test_other_report_is_filed_under_the_hazard_the_words_describe(string $text, string $expected): void
    {
        $this->assertSame($expected, BisayaDictionary::understand('other', $text)['category']);
    }

    public function test_the_category_the_resident_picked_is_never_overridden(): void
    {
        $understood = BisayaDictionary::understand('tree', 'Dakong lubak sa dalan atbang sa eskwelahan');

        $this->assertSame('tree', $understood['category']);
    }

    public function test_unclear_or_mixed_text_stays_in_other(): void
    {
        $this->assertSame('other', BisayaDictionary::understand('other', 'Naay nagbitay nga wire sa atubangan sa tindahan')['category']);
        // Condition words (cut, damaged, deep) fit every hazard, so they never pick a category.
        $this->assertSame('other', BisayaDictionary::understand('other', 'Naputol ang wire ug naguba ang kable')['category']);
        // Road and streetlight words tie, so the dictionary does not guess.
        $this->assertSame('other', BisayaDictionary::understand('other', 'Lubak sa dalan ug patay ang suga sa poste')['category']);
    }

    public function test_it_returns_the_english_meaning_of_each_bisaya_word_it_found(): void
    {
        $terms = BisayaDictionary::understand('other', 'Nabahaan ang kanal, naay lubaklubak sa dalan')['terms'];

        $this->assertSame('flood', $terms['baha']);
        $this->assertSame('drainage canal', $terms['kanal']);
        $this->assertSame('pothole', $terms['lubak']);
    }

    public function test_condition_words_are_translated_too(): void
    {
        $terms = BisayaDictionary::understand('other', 'Lawom nga lubak, naguba ang dalan')['terms'];

        $this->assertSame('deep', $terms['lawom']);
        $this->assertSame('damaged or broken', $terms['guba']);
    }

    #[DataProvider('dangerWords')]
    public function test_words_for_injury_or_fire_mark_the_report_urgent(string $text, bool $urgent): void
    {
        $this->assertSame($urgent, BisayaDictionary::understand('road', $text)['urgent']);
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function dangerWords(): array
    {
        return [
            'injured' => ['Naay nasamdan sa lubak sa dalan', true],
            'fire' => ['Nasunog ang poste sa atubangan sa eskwelahan', true],
            'electrocuted' => ['Nakuryente ang bata sa naputol nga wire', true],
            'hit by a vehicle' => ['Nabundol ang bata sa dalan nga walay suga', true],
            'bleeding' => ['Nagdugo ang tiil sa nahulog sa kanal', true],
            'sparks' => ['Naay spark sa poste kagabii', true],
            'nobody hurt' => ['Walay nasamdan pero dako ang lubak sa dalan', false],
            'not yet hurt' => ['Wala pa\'y nasamdan pero delikado ang dalan', false],
            'burned on purpose' => ['Gisunog nila ang basura tapad sa kanal', false],
            'plain hazard' => ['Dako nga lubak sa dalan atbang sa eskwelahan', false],
        ];
    }

    public function test_bisaya_profanity_is_refused_in_a_description(): void
    {
        $this->assertSame(MeaningfulDescription::MESSAGES['rude'], MeaningfulDescription::problem('Yawa ning lubak sa dalan'));
        $this->assertNull(MeaningfulDescription::problem('Dako nga lubak sa dalan atbang sa eskwelahan'));
    }

    public function test_an_other_report_written_in_bisaya_is_saved_under_its_hazard(): void
    {
        $reference = $this->postJson(route('reports.store'), $this->payload([
            'category' => 'other',
            'description' => 'Dakong lubak sa dalan atbang sa eskwelahan',
        ]))->assertCreated()->json('reference');

        $report = Report::where('reference_code', $reference)->firstOrFail();
        $this->assertSame('road', $report->category);
        $this->assertSame('normal', $report->priority);
    }

    public function test_a_bisaya_report_about_an_injury_is_saved_as_urgent(): void
    {
        $reference = $this->postJson(route('reports.store'), $this->payload([
            'description' => 'Naay nasamdan nga motorista sa lubak sa dalan',
        ]))->assertCreated()->json('reference');

        $this->assertSame('urgent', Report::where('reference_code', $reference)->value('priority'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category' => 'road',
            'latitude' => 7.3085,
            'barangay' => 'Gredu (Poblacion)',
            'longitude' => 125.6850,
            'description' => 'Deep pothole in the middle of the road.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ], $overrides);
    }
}
