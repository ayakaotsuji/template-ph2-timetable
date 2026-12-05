<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimetableEntryTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_displays_the_entry_form(): void
    {
        $this->get('/entries/create')
            ->assertOk()
            ->assertSee('曜日')
            ->assertSee('時限')
            ->assertSee('授業名')
            ->assertSee('教室');
    }

    public function test_store_creates_an_entry_and_redirects_to_the_index(): void
    {
        $response = $this->post('/entries', [
            'day' => 1,
            'period' => 2,
            'title' => '数学',
            'room' => 'A101',
        ]);

        $response->assertRedirect('/entries');
        $this->assertDatabaseHas('timetable_entries', [
            'day' => 1,
            'period' => 2,
            'title' => '数学',
            'room' => 'A101',
        ]);
    }
}
