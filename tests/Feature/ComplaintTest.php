<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $changes = []): array
    {
        return array_merge([
            'student_name' => 'Test Student', 'roll_no' => 'T-1', 'department' => 'IT',
            'category' => 'Academic Issue', 'priority' => 'Normal', 'subject' => 'Result not showing',
            'description' => 'My result is missing from the portal.',
        ], $changes);
    }

    public function test_valid_complaint_is_saved_as_pending_with_a_tracking_id(): void
    {
        $response = $this->post('/complaints', $this->data());

        $complaint = Complaint::sole();
        $response->assertRedirect(route('complaints.show', $complaint))
            ->assertSessionHas('success', 'Complaint submitted successfully. Tracking ID: #'.$complaint->id);
        $this->assertSame('Pending', $complaint->fresh()->status);
    }

    public function test_required_fields_are_checked(): void
    {
        $this->post('/complaints', [])->assertSessionHasErrors([
            'student_name', 'roll_no', 'department', 'category', 'priority', 'subject', 'description',
        ]);
        $this->assertSame(0, Complaint::count());
    }

    public function test_description_needs_ten_characters(): void
    {
        $this->post('/complaints', $this->data(['description' => str_repeat('a', 9)]))->assertSessionHasErrors('description');
        $this->post('/complaints', $this->data(['description' => str_repeat('a', 10)]))->assertSessionHasNoErrors();
        $this->assertSame(1, Complaint::count());
    }

    public function test_invalid_email_is_refused(): void
    {
        $this->post('/complaints', $this->data(['email' => 'not-an-email']))->assertSessionHasErrors('email');
    }

    public function test_sql_text_is_stored_as_plain_text(): void
    {
        $this->post('/complaints', $this->data(['student_name' => "' OR 1=1 --"]));
        $this->assertSame("' OR 1=1 --", Complaint::sole()->student_name);
    }

    public function test_script_in_subject_is_escaped(): void
    {
        $complaint = Complaint::create($this->data(['subject' => '<script>alert(1)</script>']));

        $this->get(route('complaints.show', $complaint))
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_list_can_be_searched_and_filtered(): void
    {
        Complaint::create($this->data(['subject' => 'Library AC']));
        Complaint::create($this->data(['subject' => 'Fee challan', 'status' => 'Resolved']));

        $this->get('/complaints?search=Library')->assertSee('Library AC')->assertDontSee('Fee challan');
        $this->get('/complaints?status=Resolved')->assertSee('Fee challan')->assertDontSee('Library AC');
    }

    public function test_dashboard_is_for_admins_and_filters_by_status(): void
    {
        Complaint::create($this->data(['subject' => 'Library AC']));
        Complaint::create($this->data(['subject' => 'Fee challan', 'status' => 'Resolved']));

        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/admin/dashboard?status=Resolved')->assertSee('Fee challan')->assertDontSee('Library AC');
    }

    public function test_unknown_status_is_refused(): void
    {
        $complaint = Complaint::create($this->data());

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->patch(route('complaints.status', $complaint), ['status' => 'Hacked'])->assertSessionHasErrors('status');
        $this->assertSame('Pending', $complaint->fresh()->status);
    }
}
