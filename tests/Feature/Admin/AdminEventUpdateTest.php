<?php

namespace Tests\Feature\Admin;

use App\Event;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminEventUpdateTest extends TestCase
{
    use RefreshDatabase;

    private $tmp;

    protected function setUp(): void
    {
        parent::setUp();

        // EventFiles writes to the real storage path; keep the developer's uploads out of it.
        $this->tmp = sys_get_temp_dir() . '/az-test-' . uniqid();
        $this->app->useStoragePath($this->tmp);
        config(['filesystems.disks.local.root' => $this->tmp . '/app']);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->tmp);
        parent::tearDown();
    }

    public function testUpdateSavesFieldsAndCropsCover()
    {
        $event = new Event;
        $event->city = 'Old';
        $event->date_begin = '2030-01-01';
        $event->save();

        $this->actingAs(User::factory()->create(['type' => 'supaBoss']))
            ->post("/admin/events/{$event->id}/edit", [
                'city'         => 'Москва',
                'date_begin'   => '15.03.2030',
                'is_publish'   => 'yes',
                'button_label' => 'Билеты',
                'tickets_url'  => 'https://example.com/?a=1',
                'cover'        => UploadedFile::fake()->image('cover.jpg', 2400, 1200),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect("/admin/events/{$event->id}/edit");

        $event->refresh();
        $this->assertSame('Москва', $event->city);
        $this->assertSame('2030-03-15', $event->date_begin->format('Y-m-d'));
        $this->assertSame('https://example.com/?a=1', base64_decode($event->tickets_url));

        [$width, $height, $type] = getimagesize("{$this->tmp}/app/public/EventImages/{$event->id}/cover.jpg");
        $this->assertSame([900, 600, IMAGETYPE_JPEG], [$width, $height, $type]);

        // nginx serves covers as a different user, so the directory must be world-readable.
        $this->assertSame(0755, fileperms("{$this->tmp}/app/public/EventImages/{$event->id}") & 0777);

        $this->get('/')->assertOk()->assertSee('Москва')->assertSee('https://example.com/?a=1');
        $this->get('/api/events')->assertJsonPath('data.0.date_begin', '2030-03-15 00:00:00');
    }

    public function testLayoutRendersWithoutSeoAndMagicline()
    {
        $this->get('/')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/password/reset')->assertOk();
    }

    public function testHomeRedirectsToAdmin()
    {
        $this->actingAs(User::factory()->create(['type' => 'supaBoss']))->get('/home')->assertRedirect('/admin');
    }
}
