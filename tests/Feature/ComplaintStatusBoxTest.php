<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintStatusBoxTest extends TestCase
{
    use RefreshDatabase;

    private function complaint(): Complaint
    {
        return Complaint::create([
            'student_name' => 'Test Student', 'roll_no' => 'T-1', 'department' => 'CS',
            'category' => 'Other', 'priority' => 'Normal', 'subject' => 'Test subject',
            'description' => 'Test description', 'status' => 'Pending',
        ]);
    }

    public function test_visitors_and_students_do_not_see_the_status_box(): void
    {
        $url = route('complaints.show', $this->complaint());

        $this->get($url)->assertOk()->assertSee('Test subject')->assertDontSee('Admin Status Update');
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get($url)->assertOk()->assertDontSee('Admin Status Update');
    }

    public function test_only_admins_can_see_and_use_the_status_box(): void
    {
        $complaint = $this->complaint();
        $url = route('complaints.status', $complaint);

        $this->patch($url, ['status' => 'Resolved'])->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->patch($url, ['status' => 'Resolved'])->assertForbidden();
        $this->assertSame('Pending', $complaint->fresh()->status);

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('complaints.show', $complaint))->assertSee('Admin Status Update');
        $this->patch($url, ['status' => 'Resolved'])->assertRedirect();
        $this->assertSame('Resolved', $complaint->fresh()->status);
    }
}
