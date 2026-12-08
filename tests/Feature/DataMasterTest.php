<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataMasterTest extends TestCase
{
    use RefreshDatabase;

    public function test_eloquent_relationships_work_as_expected(): void
    {
        $this->seed();

        $this->assertSame('Back End Developer', Employee::find(2)->position->name);
        $this->assertTrue(Position::find(3)->employees->pluck('firstname')->contains('Berlian'));
    }

    public function test_all_pages_use_layout_and_render_correctly(): void
    {
        $this->seed();

        $this->get('/home')->assertOk()->assertSee('Well done! this is Home.');
        $this->get('/profile')->assertOk()->assertSee('Well done! this is My Profile.');
        $this->get('/welcome')->assertOk();

        $this->get('/employees')
            ->assertOk()
            ->assertSee('Purnama')
            ->assertSee('Front End Developer')
            ->assertSee('Adzanil')
            ->assertSee('Berlian');

        $this->get('/employees/create')->assertOk()->assertSee('FE - Front End Developer');
        $this->get('/employees/1')->assertOk()->assertSee('purnama.anaking@gmail.com');
        $this->get('/employees/999')->assertNotFound();
    }

    public function test_employee_eloquent_crud_and_timestamps_work(): void
    {
        $this->seed();

        // Validation failure & unique email
        $this->post('/employees', [
            'firstName' => '',
            'lastName' => '',
            'email' => 'purnama.anaking@gmail.com',
            'age' => 'dua puluh',
            'position' => 1,
        ])->assertSessionHasErrors(['firstName', 'lastName', 'email', 'age']);

        // Store via Eloquent save() -> auto fills created_at & updated_at
        $this->post('/employees', [
            'firstName' => 'Budi',
            'lastName' => 'Santoso',
            'email' => 'budi@example.com',
            'age' => 30,
            'position' => 2,
        ])->assertRedirect('/employees');

        $budi = Employee::where('email', 'budi@example.com')->firstOrFail();
        $this->assertNotNull($budi->created_at);
        $this->assertNotNull($budi->updated_at);

        // Edit & Update
        $this->get("/employees/{$budi->id}/edit")->assertOk()->assertSee('budi@example.com');
        $this->put("/employees/{$budi->id}", [
            'firstName' => 'Budi',
            'lastName' => 'Santoso',
            'email' => 'budi@example.com',
            'age' => 31,
            'position' => 3,
        ])->assertRedirect('/employees');

        $this->assertDatabaseHas('employees', [
            'id' => $budi->id,
            'age' => 31,
            'position_id' => 3,
        ]);

        // Destroy
        $this->delete("/employees/{$budi->id}")->assertRedirect('/employees');
        $this->assertDatabaseMissing('employees', ['id' => $budi->id]);
    }
}
