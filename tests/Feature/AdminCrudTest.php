<?php

namespace Tests\Feature;

use App\Filament\Resources\Enquiries\Pages\CreateEnquiry;
use App\Filament\Resources\Enquiries\Pages\EditEnquiry;
use App\Filament\Resources\Enquiries\Pages\ListEnquiries;
use App\Filament\Resources\Enquiries\Schemas\EnquiryDetailsForm;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Enquiry;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_admin_adds_an_enquiry_taken_by_phone(): void
    {
        Livewire::test(CreateEnquiry::class)
            ->fillForm([
                'full_name' => 'Walk In Client',
                'phone' => '0786 306 670',
                'programme_interest' => 'Safaris',
                'message' => 'Called about a gorilla trek.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('enquiries', [
            'full_name' => 'Walk In Client',
            'form_type' => EnquiryDetailsForm::PHONE_OR_WALK_IN,
        ]);
    }

    public function test_an_added_enquiry_needs_a_phone_or_an_email(): void
    {
        Livewire::test(CreateEnquiry::class)
            ->fillForm(['full_name' => 'No Contact', 'phone' => null, 'email' => null])
            ->call('create')
            ->assertHasFormErrors(['phone', 'email']);
    }

    public function test_admin_edits_and_deletes_an_enquiry(): void
    {
        $enquiry = Enquiry::factory()->create(['full_name' => 'Jane Traveler']);

        Livewire::test(EditEnquiry::class, ['record' => $enquiry->getRouteKey()])
            ->fillForm(['full_name' => 'Jane Traveller'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertSame('Jane Traveller', $enquiry->refresh()->full_name);

        Livewire::test(ListEnquiries::class)
            ->callAction(TestAction::make(DeleteAction::class)->table($enquiry));
        $this->assertModelMissing($enquiry);
    }

    public function test_admin_adds_and_edits_a_staff_account(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Grace Staff',
                'email' => 'grace@aventraug.com',
                'password' => 'safari-2027',
                'password_confirmation' => 'safari-2027',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $staff = User::query()->where('email', 'grace@aventraug.com')->firstOrFail();
        $this->assertTrue(Hash::check('safari-2027', $staff->password));

        Livewire::test(EditUser::class, ['record' => $staff->getRouteKey()])
            ->fillForm(['name' => 'Grace Nakato', 'password' => '', 'password_confirmation' => ''])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Grace Nakato', $staff->refresh()->name);
        $this->assertTrue(Hash::check('safari-2027', $staff->password), 'Leaving the password empty keeps the old one.');
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $colleague = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->assertActionHidden(TestAction::make(DeleteAction::class)->table(auth()->user()))
            ->assertActionVisible(TestAction::make(DeleteAction::class)->table($colleague));
    }
}
