<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\SellerStatus;
use App\Models\Seller;
use App\Models\SellerBankAccount;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetAndBankVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_seller_forgot_and_reset_password_redirects_to_seller_login(): void
    {
        Notification::fake();

        $sellerUser = User::factory()->create([
            'email' => 'merchant.reset@onestall.in',
            'password' => Hash::make('OldPass@123'),
        ]);
        $sellerUser->assignRole('seller_owner');
        Seller::factory()->create([
            'user_id' => $sellerUser->id,
            'status' => SellerStatus::APPROVED,
        ]);

        $this->get(route('seller.login'))
            ->assertStatus(200)
            ->assertSee(route('seller.password.request'), false);

        $this->get(route('seller.password.request'))
            ->assertStatus(200)
            ->assertSee('Reset Seller Password')
            ->assertSee(route('seller.login'), false);

        $this->post(route('seller.password.email'), ['email' => $sellerUser->email])
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($sellerUser, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
            $token = $notification->token;
            return true;
        });
        $this->assertNotNull($token);

        $this->get(route('seller.password.reset', ['token' => $token, 'email' => $sellerUser->email]))
            ->assertStatus(200)
            ->assertSee(route('seller.password.store'), false);

        $resetRes = $this->post(route('seller.password.store'), [
            'token' => $token,
            'email' => $sellerUser->email,
            'password' => 'NewSellerPass@2026',
            'password_confirmation' => 'NewSellerPass@2026',
        ]);

        $resetRes->assertRedirect(route('seller.login'));
        $this->assertTrue(Hash::check('NewSellerPass@2026', $sellerUser->fresh()->password));
    }

    public function test_admin_forgot_and_reset_password_redirects_to_admin_login(): void
    {
        Notification::fake();

        $admin = User::factory()->create([
            'email' => 'ops.reset@onestall.in',
            'password' => Hash::make('OldAdmin@123'),
        ]);
        $admin->assignRole('super_admin');

        $this->get(route('admin.login'))
            ->assertStatus(200)
            ->assertSee(route('admin.password.request'), false);

        $this->get(route('admin.password.request'))
            ->assertStatus(200)
            ->assertSee('Reset Admin Password')
            ->assertSee(route('admin.login'), false);

        $this->post(route('admin.password.email'), ['email' => $admin->email])
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($admin, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
            $token = $notification->token;
            return true;
        });
        $this->assertNotNull($token);

        $resetRes = $this->post(route('admin.password.store'), [
            'token' => $token,
            'email' => $admin->email,
            'password' => 'NewAdminPass@2026',
            'password_confirmation' => 'NewAdminPass@2026',
        ]);

        $resetRes->assertRedirect(route('admin.login'));
        $this->assertTrue(Hash::check('NewAdminPass@2026', $admin->fresh()->password));
    }

    public function test_logged_in_admin_can_view_profile_and_update_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin.self@onestall.in',
            'password' => Hash::make('InitialPass@123'),
        ]);
        $admin->assignRole('super_admin');

        $this->actingAs($admin)->get(route('admin.profile'))
            ->assertStatus(200)
            ->assertSee('Reset / Change Password');

        // Rejects wrong current password
        $this->actingAs($admin)->put(route('admin.password.update'), [
            'current_password' => 'WrongPassword!',
            'password' => 'UpdatedAdmin@456',
            'password_confirmation' => 'UpdatedAdmin@456',
        ])->assertSessionHasErrors('current_password');

        // Updates password when current_password matches
        $this->actingAs($admin)->put(route('admin.password.update'), [
            'current_password' => 'InitialPass@123',
            'password' => 'UpdatedAdmin@456',
            'password_confirmation' => 'UpdatedAdmin@456',
        ])->assertRedirect(route('admin.profile') . '#password-security')
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('UpdatedAdmin@456', $admin->fresh()->password));
    }

    public function test_logged_in_seller_can_update_password_and_bank_account_visible_to_admin(): void
    {
        $admin = User::factory()->create(['email' => 'admin.viewer@onestall.in']);
        $admin->assignRole('super_admin');

        $sellerUser = User::factory()->create([
            'email' => 'seller.self@onestall.in',
            'password' => Hash::make('SellerOld@123'),
        ]);
        $sellerUser->assignRole('seller_owner');
        $seller = Seller::factory()->create([
            'user_id' => $sellerUser->id,
            'status' => SellerStatus::APPROVED,
        ]);

        // Seller changes password in-panel
        $this->actingAs($sellerUser)->put(route('seller.password.update'), [
            'current_password' => 'SellerOld@123',
            'password' => 'SellerNew@999',
            'password_confirmation' => 'SellerNew@999',
        ])->assertRedirect(route('seller.profile') . '#security')
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('SellerNew@999', $sellerUser->fresh()->password));

        // Seller adds/updates bank account
        $this->actingAs($sellerUser)->put(route('seller.bank_account.update'), [
            'account_holder' => 'Apex Verified Traders',
            'bank_name' => 'HDFC Bank',
            'branch_name' => 'Koramangala',
            'ifsc' => 'HDFC0001234',
            'account_no' => '50200099887766',
            'account_no_confirmation' => '50200099887766',
        ])->assertRedirect(route('seller.profile') . '#bank')
            ->assertSessionHas('success');

        $bank = SellerBankAccount::where('seller_id', $seller->id)->first();
        $this->assertNotNull($bank);
        $this->assertEquals('50200099887766', $bank->account_no);

        // Admin views Seller page and sees full decrypted bank account number + IFSC + holder
        $this->actingAs($admin)->get(route('admin.sellers.show', ['seller' => $seller, 'tab' => 'bank']))
            ->assertStatus(200)
            ->assertSee('50200099887766')
            ->assertSee('HDFC0001234')
            ->assertSee('Apex Verified Traders');

        // Admin verifies bank account
        $this->actingAs($admin)->post(route('admin.sellers.bank.verify', [$seller, $bank]), [
            'verified' => '1',
        ])->assertRedirect();
        $this->assertNotNull($bank->fresh()->verified_at);
    }

    public function test_admin_can_reset_seller_password_from_seller_detail(): void
    {
        Notification::fake();

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $sellerUser = User::factory()->create([
            'email' => 'seller.helped@onestall.in',
            'password' => Hash::make('OldSellerPass@1'),
        ]);
        $sellerUser->assignRole('seller_owner');
        $seller = Seller::factory()->create([
            'user_id' => $sellerUser->id,
            'status' => SellerStatus::APPROVED,
        ]);

        // Direct password reset by Admin
        $this->actingAs($admin)->post(route('admin.sellers.reset_password', $seller), [
            'mode' => 'direct',
            'password' => 'TempAdminSet@2026',
            'password_confirmation' => 'TempAdminSet@2026',
        ])->assertRedirect()
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('TempAdminSet@2026', $sellerUser->fresh()->password));

        // Email reset link trigger by Admin
        $this->actingAs($admin)->post(route('admin.sellers.reset_password', $seller), [
            'mode' => 'email',
        ])->assertRedirect()
            ->assertSessionHas('success');

        Notification::assertSentTo($sellerUser, ResetPassword::class);
    }
}
