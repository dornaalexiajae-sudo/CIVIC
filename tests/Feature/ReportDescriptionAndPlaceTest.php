<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Rules\MeaningfulDescription;
use App\Services\BarangayLocator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Report form: the description must be a real report, and the pin fills in Barangay and Location details. */
class ReportDescriptionAndPlaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function realDescriptions(): array
    {
        return [
            'english' => ['Streetlight is flickering all night near the gate.'],
            'filipino' => ['May malaking lubak sa kalsada malapit sa eskwelahan.'],
            'taglish' => ['Baha na naman sa Purok 3, clogged yung kanal sa tabi ng market.'],
            'with numbers' => ['Pole P-402 has been dark since Nov 12, about 20 meters from the chapel.'],
            'short but real' => ['Fallen tree branch.'],
            'animal on road' => ['May patay na hayop sa gitna ng kalsada.'],
            'strengths word' => ['The strengths of the bridge rails look weak and rusted.'],
            'ñ letters' => ['Lubak sa daan papuntang Santo Niño chapel, delikado sa motor.'],
        ];
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function badDescriptions(): array
    {
        return [
            'keyboard mash' => ['asdfgh jklqwr sdfghj zxcvbn', 'gibberish'],
            'mash mixed in' => ['sdfghjk qwrtpl broken light', 'gibberish'],
            'placeholder' => ['asdf asdf qwerty test', 'gibberish'],
            'test post' => ['This is a test only please ignore', 'test'],
            'lorem ipsum' => ['Lorem ipsum dolor sit amet consectetur', 'test'],
            'english profanity' => ['This fucking pothole broke my tire again.', 'rude'],
            'filipino profanity' => ['Putangina ang laki ng lubak dito sa kanto.', 'rude'],
            'spaced profanity' => ['Putang ina sira na naman ang ilaw dito.', 'rude'],
            'repeated words' => ['pothole pothole pothole pothole pothole', 'repeated'],
            'stretched letters' => ['heeeeelp the road is flooded', 'stretched'],
            'mostly numbers' => ['12345 67890 !!!! ab cd ef', 'symbols'],
            'too few words' => ['Broken!!!!!!!!!', 'too_few_words'],
            'link' => ['Check this out www.example.test for the pothole', 'link'],
        ];
    }

    #[DataProvider('realDescriptions')]
    public function test_real_descriptions_pass(string $text): void
    {
        $this->assertNull(MeaningfulDescription::problem($text));
    }

    #[DataProvider('badDescriptions')]
    public function test_junk_descriptions_are_rejected_with_the_right_message(string $text, string $messageKey): void
    {
        $this->assertSame(MeaningfulDescription::MESSAGES[$messageKey], MeaningfulDescription::problem($text));
    }

    public function test_store_rejects_a_gibberish_description_and_saves_nothing(): void
    {
        $this->postJson(route('reports.store'), [
            'category' => 'road',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'description' => 'asdfgh jklqwr sdfghj zxcvbn',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ])->assertUnprocessable()->assertJsonValidationErrors(['description' => MeaningfulDescription::MESSAGES['gibberish']]);

        $this->assertSame(0, Report::count());
    }

    public function test_report_form_ships_the_same_rules_to_the_browser(): void
    {
        $this->get(route('reports.create'))
            ->assertOk()
            ->assertSee('map\/place', false) // @json escapes slashes
            ->assertSee(MeaningfulDescription::MESSAGES['gibberish'], false)
            ->assertSee('"putangina"', false);
    }

    public function test_place_lookup_returns_the_official_barangay_and_street(): void
    {
        config(['panabo.verify_with_osm' => true]);
        Http::fake(['nominatim.openstreetmap.org/*' => Http::response(['address' => [
            'road' => 'Quezon Street',
            'neighbourhood' => 'Purok 5',
            'village' => 'Gredu',
            'city' => 'Panabo',
        ]])]);

        $this->getJson(route('map.place', ['latitude' => 7.3085, 'longitude' => 125.6850]))
            ->assertOk()
            ->assertExactJson(['barangay' => 'Gredu (Poblacion)', 'details' => 'Quezon Street, Purok 5', 'landmark' => null]);
    }

    public function test_a_known_subdivision_overrides_the_barangay_openstreetmap_gives(): void
    {
        config(['panabo.verify_with_osm' => true]);
        Http::fake(['nominatim.openstreetmap.org/*' => Http::response(['address' => [
            'neighbourhood' => 'Purok 7',
            'village' => 'Datu Abdul Dadia',
        ]])]);

        $this->getJson(route('map.place', ['latitude' => 7.32882, 'longitude' => 125.67024]))
            ->assertOk()
            ->assertExactJson([
                'barangay' => 'New Visayas',
                'details' => 'Purok 7, Golden Heights Subdivision',
                'landmark' => null,
            ]);

        // Well outside the subdivision, OpenStreetMap's answer stands.
        $this->getJson(route('map.place', ['latitude' => 7.3350, 'longitude' => 125.6702]))
            ->assertOk()->assertJsonPath('barangay', 'Datu Abdul Dadia');
    }

    public function test_place_lookup_names_the_place_the_pin_is_on_as_the_landmark(): void
    {
        $locator = app(BarangayLocator::class);

        $named = $locator->fromAddress(['school' => 'Panabo National High School', 'road' => 'Quezon Street', 'village' => 'Gredu']);
        $this->assertSame('Panabo National High School', $named['landmark']);

        $tagOnly = $locator->fromAddress(['amenity' => 'school', 'road' => 'Quezon Street']);
        $this->assertNull($tagOnly['landmark']);
    }

    public function test_place_lookup_is_cached_per_spot(): void
    {
        config(['panabo.verify_with_osm' => true]);
        Http::fake(['nominatim.openstreetmap.org/*' => Http::response(['address' => ['road' => 'Rizal Street', 'village' => 'Cagangohan']])]);

        $this->getJson(route('map.place', ['latitude' => 7.31, 'longitude' => 125.68]))->assertOk();
        $this->getJson(route('map.place', ['latitude' => 7.31, 'longitude' => 125.68]))->assertOk();

        Http::assertSentCount(1);
    }

    public function test_place_lookup_gives_nulls_when_the_service_is_down_or_switched_off(): void
    {
        $this->getJson(route('map.place', ['latitude' => 7.3085, 'longitude' => 125.6850]))
            ->assertOk()->assertExactJson(['barangay' => null, 'details' => null, 'landmark' => null]);

        config(['panabo.verify_with_osm' => true]);
        Http::fake(['nominatim.openstreetmap.org/*' => Http::response('', 503)]);

        $this->getJson(route('map.place', ['latitude' => 7.3086, 'longitude' => 125.6851]))
            ->assertOk()->assertExactJson(['barangay' => null, 'details' => null, 'landmark' => null]);
    }

    public function test_place_lookup_rejects_points_outside_panabo(): void
    {
        $this->getJson(route('map.place', ['latitude' => 7.07, 'longitude' => 125.61]))
            ->assertUnprocessable()->assertJsonValidationErrors(['latitude']);
    }

    /**
     * @return array<string, array{string, ?string}>
     */
    public static function osmNames(): array
    {
        return [
            'plain' => ['Cagangohan', 'Cagangohan'],
            'with barangay prefix' => ['Barangay Kasilak', 'Kasilak'],
            'brgy abbreviation' => ['Brgy. San Vicente', 'San Vicente'],
            'without poblacion' => ['Gredu', 'Gredu (Poblacion)'],
            'sto abbreviation, no tilde' => ['Sto. Nino', 'Santo Niño (Poblacion)'],
            'alternate name in brackets' => ['Dalisay', 'New Malaga (Dalisay)'],
            'dotted initials' => ['JP Laurel', 'J.P. Laurel'],
            'poblacion alone is too vague' => ['Poblacion', null],
            'not a panabo barangay' => ['Visayan Village', null],
        ];
    }

    #[DataProvider('osmNames')]
    public function test_osm_names_match_the_official_barangay_list(string $osmName, ?string $official): void
    {
        $this->assertSame($official, app(BarangayLocator::class)->matchBarangay($osmName));
    }

    public function test_a_purok_named_like_the_barangay_is_not_repeated_in_the_details(): void
    {
        $place = app(BarangayLocator::class)->fromAddress(['village' => 'Kasilak', 'neighbourhood' => 'Kasilak']);

        $this->assertSame(['barangay' => 'Kasilak', 'details' => null, 'landmark' => null], $place);
    }
}
