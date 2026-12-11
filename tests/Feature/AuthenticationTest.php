<?php

namespace Tests\Feature;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_register_and_is_a_customer(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Customer',
            'email' => 'new@example.com',
            'phone' => '+63 917 000 0000',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // must be ignored
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertSame('customer', User::where('email', 'new@example.com')->value('role'));
    }

    public function test_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_is_sent_to_the_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_customers_cannot_open_admin_pages(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/dashboard')->assertForbidden();
    }

    public function test_customer_cannot_view_someone_elses_request(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $req = ServiceRequest::create([
            'user_id' => $owner->id, 'appliance_type' => 'Dryer', 'brand_model' => 'X1',
            'service_type' => 'repair', 'service_method' => 'home', 'preferred_date' => now()->addDay(),
            'preferred_time' => '08:00 AM - 10:00 AM', 'description' => 'Does not heat up at all.',
        ]);

        $this->actingAs($other)->get("/requests/{$req->id}")->assertNotFound();
    }
}
