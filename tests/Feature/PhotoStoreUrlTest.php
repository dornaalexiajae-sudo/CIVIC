<?php

namespace Tests\Feature;

use App\Support\PhotoStore;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoStoreUrlTest extends TestCase
{
    public function test_url_is_root_relative_so_photos_load_on_any_host(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('reports/a.jpg', 'jpeg-bytes');

        $this->assertSame('/storage/reports/a.jpg', PhotoStore::url('reports/a.jpg'));
        $this->assertSame('/storage/reports/a.jpg', PhotoStore::url('/storage/reports/a.jpg'));
    }

    public function test_missing_files_and_absolute_urls(): void
    {
        Storage::fake('public');

        $this->assertNull(PhotoStore::url('reports/missing.jpg'));
        $this->assertNull(PhotoStore::url(null));
        $this->assertSame('https://example.com/a.jpg', PhotoStore::url('https://example.com/a.jpg'));
    }
}
