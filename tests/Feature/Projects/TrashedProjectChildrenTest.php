<?php

use App\Models\BusinessSettings;
use App\Models\Cost;
use App\Models\Document;
use App\Models\Meeting;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

beforeEach(function () {
    resetBusinessSettingsCache();
    BusinessSettings::current()->update(['default_currency' => 'EUR']);
    $this->actingAs(User::factory()->create());

    // A soft-deleted project whose children are still in the database
    $this->trashed = Project::factory()->create(['name' => 'Trashed Project XYZ']);

    Task::factory()->forProject($this->trashed)->todo()->create(['due_date' => now()->addDays(2)]);
    Meeting::factory()->forProject($this->trashed)->upcoming()->create();
    Payment::factory()->forProject($this->trashed)->paid()->create(['paid_at' => now()]);
    Payment::factory()->forProject($this->trashed)->overdue()->create();
    Cost::create([
        'project_id' => $this->trashed->id,
        'amount' => 100,
        'currency' => 'EUR',
        'type' => 'hosting',
        'paid_at' => now(),
    ]);
    Document::factory()->forProject($this->trashed)->create();

    $this->trashed->delete();
});

test('pages do not crash when a project is in the trash', function (string $route) {
    $this->get(route($route))
        ->assertOk()
        ->assertDontSee('Trashed Project XYZ');
})->with([
    'dashboard',
    'tasks.index',
    'meetings.index',
    'payments.index',
    'costs.index',
    'documents.index',
    'timesheets.index',
]);

test('statistics monthly detail does not crash when a project is in the trash', function () {
    $this->get(route('statistics.index', ['year' => now()->year, 'month' => now()->month]))
        ->assertOk()
        ->assertDontSee('Trashed Project XYZ');
});
