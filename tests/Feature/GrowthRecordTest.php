<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\GrowthRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrowthRecordTest extends TestCase
{
    use RefreshDatabase;

    private function child(): Child
    {
        return Child::create([
            'nik' => '3201010101230001', 'name' => 'Aisyah', 'gender' => 'P', 'birth_weight' => 3.2, 'address' => 'Jl. Contoh No. 1', 'mother_name' => 'Ibu Contoh',
            'birth_date' => now()->subMonths(12)->toDateString(),
        ]);
    }

    public function test_can_store_record_and_status_is_computed(): void
    {
        $child = $this->child();

        $this->post(route('growth-records.store'), [
            'child_id' => $child->id,
            'examined_at' => now()->toDateString(),
            'weight' => 8.9,
            'height' => 74.0,
        ])->assertRedirect(route('growth-records.index'));

        $this->assertDatabaseHas('growth_records', [
            'child_id' => $child->id,
            'nutrition_status' => 'Berat badan normal',
        ]);
        $this->assertTrue($child->growthRecords()->first()->child->is($child)); // relasi belongsTo
    }

    public function test_validation_rejects_bad_input(): void
    {
        $child = $this->child();

        $this->post(route('growth-records.store'), [
            'child_id' => $child->id,
            'examined_at' => now()->addDay()->toDateString(),
            'weight' => 0,
            'height' => 500,
        ])->assertSessionHasErrors(['examined_at', 'weight', 'height']);
    }

    public function test_examination_before_birth_date_is_rejected(): void
    {
        $child = $this->child();

        $this->post(route('growth-records.store'), [
            'child_id' => $child->id,
            'examined_at' => now()->subYears(2)->toDateString(),
            'weight' => 8.9, 'height' => 74,
        ])->assertSessionHasErrors('examined_at');
    }

    public function test_duplicate_date_for_same_child_is_rejected(): void
    {
        $child = $this->child();
        $payload = ['child_id' => $child->id, 'examined_at' => now()->toDateString(), 'weight' => 8.9, 'height' => 74];

        $this->post(route('growth-records.store'), $payload);
        $this->post(route('growth-records.store'), $payload)->assertSessionHasErrors('examined_at');
    }

    public function test_update_and_destroy(): void
    {
        $child = $this->child();
        $record = GrowthRecord::create([
            'child_id' => $child->id, 'examined_at' => now()->toDateString(), 'weight' => 8.9, 'height' => 74,
        ]);

        $this->put(route('growth-records.update', $record), [
            'child_id' => $child->id, 'examined_at' => now()->toDateString(), 'weight' => 9.2, 'height' => 75,
        ])->assertRedirect();
        $this->assertEquals(9.2, $record->fresh()->weight);

        $this->delete(route('growth-records.destroy', $record))->assertRedirect(route('growth-records.index'));
        $this->assertDatabaseMissing('growth_records', ['id' => $record->id]);
    }

    public function test_history_page_shows_changes_and_filters(): void
    {
        $child = $this->child();
        foreach ([[60, 8.0, 70.0], [30, 8.5, 72.0]] as [$daysAgo, $w, $h]) {
            GrowthRecord::create(['child_id' => $child->id, 'examined_at' => now()->subDays($daysAgo)->toDateString(), 'weight' => $w, 'height' => $h]);
        }

        $this->get(route('growth-records.history', $child))
            ->assertOk()->assertSee('+0.50')->assertSee('+2.0');

        $this->get(route('growth-records.history', [$child, 'date_from' => now()->subDays(40)->toDateString()]))
            ->assertOk()->assertDontSee('+0.50');
    }
}