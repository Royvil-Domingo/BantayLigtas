<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\DatabaseTestCase;

class UserAccountFieldsTest extends DatabaseTestCase
{
    public function test_account_fields_exist_on_the_users_table(): void
    {
        $this->assertTrue(Schema::hasColumns('users', [
            'status',
            'status_reason',
            'status_changed_at',
            'status_changed_by',
            'must_change_password',
            'password_changed_at',
            'temporary_password_expires_at',
            'last_login_at',
        ]));
    }

    public function test_new_user_has_active_status_and_does_not_require_password_change(): void
    {
        $user = User::factory()->create()->refresh();

        $this->assertSame(AccountStatus::Active, $user->status);
        $this->assertFalse($user->must_change_password);
        $this->assertInstanceOf(AccountStatus::class, $user->status);
        $this->assertTrue($user->isActive());
    }

    public function test_database_check_constraint_rejects_unknown_status(): void
    {
        $user = User::factory()->create();

        $this->expectException(QueryException::class);

        DB::table('users')->where('id', $user->id)->update(['status' => 'bogus']);
    }

    public function test_status_is_not_mass_assignable(): void
    {
        $user = User::create([
            'name' => 'Mass Assignment Check',
            'email' => 'mass-assignment@example.test',
            'password' => 'temporary-password',
            'status' => 'suspended',
        ])->refresh();

        $this->assertSame(AccountStatus::Active, $user->status);
    }

    public function test_email_is_normalized_and_unique_without_case_sensitivity(): void
    {
        $user = User::factory()->create(['email' => '  Example.User@Example.Test  ']);

        $this->assertSame('example.user@example.test', $user->email);

        $this->expectException(QueryException::class);

        User::factory()->create(['email' => 'EXAMPLE.USER@EXAMPLE.TEST']);
    }

    public function test_status_changed_by_reference_restricts_user_deletion(): void
    {
        $actor = User::factory()->create();
        $affectedUser = User::factory()->create();
        $affectedUser->status_changed_by = $actor->id;
        $affectedUser->save();

        $this->expectException(QueryException::class);

        $actor->delete();
    }

    public function test_suspended_factory_state_sets_suspended_status(): void
    {
        $user = User::factory()->suspended()->create()->refresh();

        $this->assertSame(AccountStatus::Suspended, $user->status);
    }

    public function test_deactivated_factory_state_sets_deactivated_status(): void
    {
        $user = User::factory()->deactivated()->create()->refresh();

        $this->assertSame(AccountStatus::Deactivated, $user->status);
    }

    public function test_must_change_password_factory_state_sets_future_expiry(): void
    {
        $user = User::factory()->mustChangePassword()->create()->refresh();

        $this->assertTrue($user->must_change_password);
        $this->assertTrue($user->temporary_password_expires_at->between(now()->addHours(71), now()->addHours(73)));
    }

    public function test_expired_temporary_password_factory_state_sets_past_expiry(): void
    {
        $user = User::factory()->withExpiredTemporaryPassword()->create()->refresh();

        $this->assertTrue($user->must_change_password);
        $this->assertTrue($user->temporary_password_expires_at->between(now()->subHours(2), now()->subMinutes(59)));
    }

    public function test_only_active_status_can_sign_in(): void
    {
        $this->assertTrue(AccountStatus::Active->canSignIn());
        $this->assertFalse(AccountStatus::Suspended->canSignIn());
        $this->assertFalse(AccountStatus::Deactivated->canSignIn());
    }
}
