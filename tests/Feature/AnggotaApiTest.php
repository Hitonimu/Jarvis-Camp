<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnggotaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_endpoint_crud_anggota_berjalan(): void
    {
        $this->getJson('/api/anggota')
            ->assertOk()
            ->assertJsonPath('data', []);

        $anggota = [
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'alamat' => 'Jakarta',
            'tanggal_daftar' => '2026-07-28',
        ];

        $response = $this->postJson('/api/anggota', $anggota)
            ->assertCreated()
            ->assertJsonFragment($anggota);

        $id = $response->json('data.id');

        $this->getJson("/api/anggota/{$id}")
            ->assertOk()
            ->assertJsonFragment($anggota);

        $perubahan = [
            'nama' => 'Budi Santoso Updated',
            'no_hp' => '081234567891',
            'alamat' => 'Bandung',
            'tanggal_daftar' => '2026-07-28',
        ];

        $this->putJson("/api/anggota/{$id}", $perubahan)
            ->assertOk()
            ->assertJsonFragment($perubahan);

        $this->deleteJson("/api/anggota/{$id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('anggota', ['id' => $id]);
    }
}
