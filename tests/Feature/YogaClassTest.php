<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\YogaClass;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class YogaClassTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_portal_displays_scheduled_yoga_classes(): void
    {
        $yogaClass = YogaClass::factory()->create([
            'class_name' => 'Morning Lotus Flow',
            'yoga_style' => 'Vinyasa',
            'instructor' => 'Ananya Sharma',
            'venue' => 'Lotus Studio A',
        ]);

        $response = $this->get(route('classes.index'));

        $response->assertOk();
        $response->assertSee('Morning Lotus Flow');
        $response->assertSee('Vinyasa');
        $response->assertSee('Ananya Sharma');
        $response->assertSee('Lotus Studio A');
        $response->assertSee('images/yoga/vinyasa.jpg', false);
        $response->assertSee(route('classes.show', $yogaClass), false);
    }

    public function test_every_standard_yoga_style_has_an_existing_category_image(): void
    {
        foreach (YogaClass::STYLES as $style) {
            $yogaClass = new YogaClass(['yoga_style' => $style]);
            $this->assertFileExists(public_path($yogaClass->categoryImage()));
        }
    }

    public function test_guest_cannot_access_admin_and_member_gets_forbidden(): void
    {
        $this->get(route('admin.classes.index'))
            ->assertRedirect(route('login'));

        $member = User::factory()->create(['role' => 'user']);

        $this->actingAs($member)
            ->get(route('admin.classes.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_yoga_class_with_valid_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $date = now()->addDays(3)->format('Y-m-d');

        $response = $this->actingAs($admin)->post(route('admin.classes.store'), [
            'class_name' => 'Evening Restorative',
            'yoga_style' => 'Restorative',
            'instructor' => 'Kavya Iyer',
            'class_date' => $date,
            'class_time' => '18:30',
            'duration_minutes' => 75,
            'capacity' => 16,
            'fee' => 550.50,
            'venue' => 'Garden Pavilion',
            'description' => 'Deep relaxation with bolsters.',
        ]);

        $created = YogaClass::query()->first();

        $this->assertNotNull($created);
        $response->assertRedirect(route('admin.classes.show', $created));
        $this->assertDatabaseHas('yoga_classes', [
            'class_name' => 'Evening Restorative',
            'yoga_style' => 'Restorative',
            'instructor' => 'Kavya Iyer',
            'duration_minutes' => 75,
            'capacity' => 16,
            'venue' => 'Garden Pavilion',
        ]);
    }

    public function test_admin_create_validates_dates_duration_and_capacity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->from(route('admin.classes.create'))
            ->post(route('admin.classes.store'), [
                'class_name' => 'Invalid Class',
                'yoga_style' => 'Hatha',
                'instructor' => 'Rohan Verma',
                'class_date' => now()->subDay()->format('Y-m-d'),
                'class_time' => '07:00',
                'duration_minutes' => 5,
                'capacity' => 0,
                'fee' => -10,
                'venue' => 'Studio B',
            ]);

        $response->assertRedirect(route('admin.classes.create'));
        $response->assertSessionHasErrors([
            'class_date',
            'duration_minutes',
            'capacity',
            'fee',
        ]);
        $this->assertDatabaseCount('yoga_classes', 0);
    }

    public function test_admin_create_rejects_excessive_duration_and_capacity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.classes.store'), [
            'class_name' => 'Too Long Class',
            'yoga_style' => 'Ashtanga',
            'instructor' => 'Meera Nair',
            'class_date' => now()->addDay()->format('Y-m-d'),
            'class_time' => '09:00',
            'duration_minutes' => 300,
            'capacity' => 250,
            'fee' => 400,
            'venue' => 'Main Hall',
        ]);

        $response->assertSessionHasErrors(['duration_minutes', 'capacity']);
    }

    public function test_admin_can_view_edit_and_delete_yoga_class(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $yogaClass = YogaClass::factory()->create([
            'class_name' => 'Old Title',
            'yoga_style' => 'Hatha',
            'instructor' => 'Rohan Verma',
            'scheduled_at' => now()->addDays(2)->setTime(8, 0),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.classes.show', $yogaClass))
            ->assertOk()
            ->assertSee('Old Title');

        $this->actingAs($admin)
            ->get(route('admin.classes.edit', $yogaClass))
            ->assertOk()
            ->assertSee('Old Title');

        $newDate = now()->addDays(5)->format('Y-m-d');

        $updateResponse = $this->actingAs($admin)->put(route('admin.classes.update', $yogaClass), [
            'class_name' => 'Updated Hatha Flow',
            'yoga_style' => 'Hatha',
            'instructor' => 'Rohan Verma',
            'class_date' => $newDate,
            'class_time' => '09:30',
            'duration_minutes' => 90,
            'capacity' => 24,
            'fee' => 600,
            'venue' => 'Rooftop Terrace',
            'description' => 'Updated notes.',
        ]);

        $updateResponse->assertRedirect(route('admin.classes.show', $yogaClass));
        $this->assertDatabaseHas('yoga_classes', [
            'id' => $yogaClass->id,
            'class_name' => 'Updated Hatha Flow',
            'duration_minutes' => 90,
            'capacity' => 24,
            'venue' => 'Rooftop Terrace',
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.classes.destroy', $yogaClass));

        $deleteResponse->assertRedirect(route('admin.classes.index'));
        $this->assertDatabaseMissing('yoga_classes', ['id' => $yogaClass->id]);
    }

    public function test_member_can_book_view_and_cancel_class_and_capacity_is_enforced(): void
    {
        $member = User::factory()->create(['role' => 'user']);
        $otherMember = User::factory()->create(['role' => 'user']);

        $yogaClass = YogaClass::factory()->create([
            'class_name' => 'Intimate Yin Session',
            'capacity' => 1,
            'fee' => 0,
            'scheduled_at' => now()->addDays(2)->setTime(18, 0),
        ]);

        $this->actingAs($member)
            ->post(route('bookings.store', $yogaClass))
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'yoga_class_id' => $yogaClass->id,
            'user_id' => $member->id,
            'status' => 'confirmed',
        ]);

        // Second user cannot book when capacity is full
        $this->actingAs($otherMember)
            ->post(route('bookings.store', $yogaClass))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('bookings', 1);

        // Member sees reservation on My Bookings page
        $this->actingAs($member)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Intimate Yin Session');

        // Another user cannot cancel someone else's booking
        $booking = Booking::query()->firstOrFail();

        $this->actingAs($otherMember)
            ->delete(route('bookings.destroy', $booking))
            ->assertForbidden();

        // Owner cancels booking
        $this->actingAs($member)
            ->delete(route('bookings.destroy', $booking))
            ->assertRedirect();

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_search_by_style_or_instructor_and_filter_by_schedule(): void
    {
        YogaClass::factory()->create([
            'class_name' => 'Power Morning',
            'yoga_style' => 'Vinyasa',
            'instructor' => 'Ananya Sharma',
            'scheduled_at' => today()->setTime(23, 0),
        ]);

        YogaClass::factory()->create([
            'class_name' => 'Deep Yin',
            'yoga_style' => 'Yin',
            'instructor' => 'Kavya Iyer',
            'scheduled_at' => now()->addDays(10)->setTime(18, 0),
        ]);

        YogaClass::factory()->create([
            'class_name' => 'Past Hatha',
            'yoga_style' => 'Hatha',
            'instructor' => 'Rohan Verma',
            'scheduled_at' => now()->subDays(3)->setTime(8, 0),
        ]);

        // Search by style
        $this->get(route('classes.index', ['q' => 'Vinyasa']))
            ->assertOk()
            ->assertSee('Power Morning')
            ->assertDontSee('Deep Yin')
            ->assertDontSee('Past Hatha');

        // Search by instructor
        $this->get(route('classes.index', ['q' => 'Kavya']))
            ->assertOk()
            ->assertSee('Deep Yin')
            ->assertDontSee('Power Morning');

        // Filter by today's schedule
        $this->get(route('classes.index', ['schedule' => 'today']))
            ->assertOk()
            ->assertSee('Power Morning')
            ->assertDontSee('Deep Yin')
            ->assertDontSee('Past Hatha');

        // Filter by upcoming schedule
        $this->get(route('classes.index', ['schedule' => 'upcoming']))
            ->assertOk()
            ->assertSee('Power Morning')
            ->assertSee('Deep Yin')
            ->assertDontSee('Past Hatha');

        // Filter by past schedule
        $this->get(route('classes.index', ['schedule' => 'past']))
            ->assertOk()
            ->assertSee('Past Hatha')
            ->assertDontSee('Power Morning');

        // Filter by style dropdown and exact date
        $this->get(route('classes.index', ['style' => 'Yin']))
            ->assertOk()
            ->assertSee('Deep Yin')
            ->assertDontSee('Power Morning');

        $this->get(route('classes.index', ['date' => now()->addDays(10)->format('Y-m-d')]))
            ->assertOk()
            ->assertSee('Deep Yin')
            ->assertDontSee('Power Morning');
    }

    public function test_editing_past_class_keeps_existing_date_but_rejects_moving_to_another_past_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pastClass = YogaClass::factory()->create([
            'class_name' => 'Historical Session',
            'scheduled_at' => now()->subDays(5)->setTime(9, 0),
        ]);

        // Keeping the existing past date/time while updating venue succeeds
        $this->actingAs($admin)->put(route('admin.classes.update', $pastClass), [
            'class_name' => 'Historical Session Updated',
            'yoga_style' => $pastClass->yoga_style,
            'instructor' => $pastClass->instructor,
            'class_date' => $pastClass->scheduled_at->format('Y-m-d'),
            'class_time' => $pastClass->scheduled_at->format('H:i'),
            'duration_minutes' => 60,
            'capacity' => 15,
            'fee' => 400,
            'venue' => 'Garden Pavilion',
        ])->assertRedirect(route('admin.classes.show', $pastClass));

        // Changing date to a different past date is rejected
        $this->actingAs($admin)->put(route('admin.classes.update', $pastClass), [
            'class_name' => 'Historical Session Updated',
            'yoga_style' => $pastClass->yoga_style,
            'instructor' => $pastClass->instructor,
            'class_date' => now()->subDays(2)->format('Y-m-d'),
            'class_time' => '10:00',
            'duration_minutes' => 60,
            'capacity' => 15,
            'fee' => 400,
            'venue' => 'Garden Pavilion',
        ])->assertSessionHasErrors(['class_date']);
    }

    public function test_member_can_pay_via_checkout_view_receipt_and_refund_on_cancel(): void
    {
        $member = User::factory()->create(['role' => 'user']);
        $otherMember = User::factory()->create(['role' => 'user']);

        $paidClass = YogaClass::factory()->create([
            'class_name' => 'Sunrise Vinyasa Premium',
            'capacity' => 10,
            'fee' => 500,
            'scheduled_at' => now()->addDays(2)->setTime(7, 0),
        ]);

        // Direct booking post on paid class redirects to checkout
        $this->actingAs($member)
            ->post(route('bookings.store', $paidClass))
            ->assertRedirect(route('checkout.show', $paidClass));

        // Checkout page renders cleanly
        $this->actingAs($member)
            ->get(route('checkout.show', $paidClass))
            ->assertOk()
            ->assertSee('Sunrise Vinyasa Premium');

        // Validation rejects invalid card number
        $this->actingAs($member)
            ->post(route('checkout.process', $paidClass), [
                'payment_method' => 'card',
                'card_holder' => 'Aarav Mehta',
                'card_number' => '123',
                'card_expiry' => '08/28',
                'card_cvv' => '123',
            ])
            ->assertSessionHasErrors(['card_number']);

        // Valid card payment creates booking + masked paid payment + redirects to receipt
        $response = $this->actingAs($member)->post(route('checkout.process', $paidClass), [
            'payment_method' => 'card',
            'card_holder' => 'Aarav Mehta',
            'card_number' => '4242 4242 4242 4242',
            'card_expiry' => '08/28',
            'card_cvv' => '123',
        ]);

        $payment = Payment::query()->first();

        $this->assertNotNull($payment);
        $response->assertRedirect(route('payments.receipt', $payment));
        $this->assertSame('paid', $payment->payment_status);
        $this->assertSame('Card •••• 4242 (08/28)', $payment->payment_details);
        $this->assertDatabaseCount('bookings', 1);

        // Owning member sees receipt; other member gets 403
        $this->actingAs($member)
            ->get(route('payments.receipt', $payment))
            ->assertOk()
            ->assertSee($payment->transaction_id);

        $this->actingAs($otherMember)
            ->get(route('payments.receipt', $payment))
            ->assertForbidden();

        // Cancelling booking refunds paid transaction and frees seat
        $booking = Booking::query()->firstOrFail();

        $this->actingAs($member)
            ->delete(route('bookings.destroy', $booking))
            ->assertRedirect();

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'payment_status' => 'refunded',
            'booking_id' => null,
        ]);
    }

    public function test_admin_can_manage_studio_cash_and_refund_payments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'user']);

        $yogaClass = YogaClass::factory()->create([
            'class_name' => 'Ashtanga Desk Pay',
            'capacity' => 8,
            'fee' => 700,
            'scheduled_at' => now()->addDays(3)->setTime(8, 0),
        ]);

        $this->actingAs($member)->post(route('checkout.process', $yogaClass), [
            'payment_method' => 'studio_cash',
        ])->assertRedirect();

        $payment = Payment::query()->firstOrFail();
        $this->assertSame('pending', $payment->payment_status);

        // Admin marks Pay-at-Studio payment as paid
        $this->actingAs($admin)
            ->patch(route('admin.payments.markPaid', $payment))
            ->assertRedirect();

        $this->assertSame('paid', $payment->fresh()->payment_status);

        // Admin views payments dashboard
        $this->actingAs($admin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee($payment->transaction_id);

        // Admin refunds payment and releases booking
        $this->actingAs($admin)
            ->patch(route('admin.payments.refund', $payment))
            ->assertRedirect();

        $this->assertSame('refunded', $payment->fresh()->payment_status);
        $this->assertDatabaseCount('bookings', 0);
    }
}
