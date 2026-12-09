<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_credentials_open_a_session_and_logout_ends_it(): void
    {
        $this->get('/admin/instruments/report/pdf')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $user = User::factory()->create();
        $credentials = ['email' => $user->email, 'password' => 'password'];
        $this->post('/login', $credentials)->assertSessionHasErrors('email')->assertSessionMissing('admin_id');
        $user->forceFill(['is_admin' => true])->save();
        $this->post('/login', $credentials)->assertSessionHas('admin_id', $user->id);
        $this->get('/admin')->assertOk()->assertSee('Belum diisi');
        $report = $this->get('/admin/instruments/report/pdf')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $report->getContent());
        $this->post('/logout')->assertRedirect('/login')->assertSessionMissing('admin_id');
        $this->get('/admin')->assertRedirect('/login');
    }

    public static function modules(): array
    {
        return [
            ['instruments', 'instruments', 'image', ['name' => 'Gitar uji', 'price' => 50000, 'type' => 'Gitar', 'brand' => 'Viznoe', 'description' => 'Akustik']],
            ['articles', 'articles', 'image', ['title' => 'Artikel uji', 'body' => 'Isi berita']],
            ['galleries', 'galleries', 'image', ['title' => 'Galeri uji', 'description' => 'Foto studio']],
            ['profile', 'company_profiles', 'logo', ['name' => 'Profil uji', 'tagline' => 'Musik', 'description' => 'Toko', 'vision' => 'Visi', 'mission' => 'Misi', 'address' => 'Alamat', 'phone' => '081234', 'email' => 'test@example.com']],
        ];
    }

    #[DataProvider('modules')]
    public function test_admin_can_manage_content_and_images(string $module, string $table, string $field, array $data): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->withSession(['admin_id' => $admin->id]);
        $base = '/admin/'.$module;
        $this->get($base)->assertOk();
        if ($module !== 'profile') {
            $this->get($base.'/create')->assertOk();
        }

        $this->post($base, [])->assertSessionHasErrors(array_keys($data));
        $this->post($base, $data + [$field => UploadedFile::fake()->image('upload.png')])->assertSessionHasNoErrors()->assertRedirect($base);
        $row = DB::table($table)->first();
        $image = public_path('assets/images/'.$row->$field);
        $this->assertFileExists($image);
        $url = $module === 'profile' ? $base : $base.'/'.$row->id;
        $public = $module === 'instruments' ? '/instrument/'.$row->id : '/';
        $this->get($public)->assertOk()->assertSee($row->$field);
        $this->get($url)->assertOk();
        if ($module !== 'profile') {
            $this->get($url.'/edit')->assertOk();
        }

        $key = array_key_first($data);
        $data[$key] .= ' revisi';
        $this->put($url, $data)->assertSessionHasNoErrors();
        $this->get($public)->assertSee($data[$key])->assertSee($row->$field);
        $this->put($url, $data + [$field => UploadedFile::fake()->image('baru.jpg')])->assertSessionHasNoErrors();
        $this->assertFileDoesNotExist($image);
        $replacement = public_path('assets/images/'.DB::table($table)->value($field));
        $this->assertFileExists($replacement);
        $this->delete($url)->assertRedirect($base);
        $this->assertFileDoesNotExist($replacement);
        $this->assertDatabaseCount($table, 0);
    }
}
