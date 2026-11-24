<?php

use App\Domain\TicketInventory;
use App\Models\{Event, TicketType, User};
use App\Services\{AttendanceService, EventRegistrationService};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function makeEventWithTier(int $capacity=2, int $quantity=2): array
{
    $event=Event::create(['title'=>'Future of Shared Spaces','description'=>'A test event','category'=>'Seminar','venue'=>'Studio A','start_date'=>now()->addDays(10),'end_date'=>now()->addDays(10)->addHour(),'registration_deadline'=>now()->addDays(8)->toDateString(),'capacity'=>$capacity,'status'=>'published','cover_color'=>'#dce9e4']);
    $type=TicketType::create(['event_id'=>$event->id,'name'=>'General admission','price'=>0,'quantity'=>$quantity]);
    return [$event,$type];
}

it('protects ticket quantity and rejects a registration beyond capacity', function () {
    $inventory=new TicketInventory(1,0);
    $inventory->reserve();
    expect($inventory->available())->toBe(0);
    expect(fn()=>$inventory->reserve())->toThrow(DomainException::class);

    [$event,$tier]=makeEventWithTier(1,1);
    $one=User::factory()->create(['role'=>'attendee','is_active'=>true]);
    $two=User::factory()->create(['role'=>'attendee','is_active'=>true]);
    $service=app(EventRegistrationService::class);
    $service->registerParticipant($one,$event->id,$tier->id);
    expect(fn()=>$service->registerParticipant($two,$event->id,$tier->id))->toThrow(ValidationException::class);
    expect(fn()=>$service->registerParticipant($one,$event->id,$tier->id))->toThrow(ValidationException::class);
});

it('allows a ticket to check in once and issues one certificate', function () {
    Storage::fake('public');
    [$event,$tier]=makeEventWithTier();
    $attendee=User::factory()->create(['role'=>'attendee','is_active'=>true]);
    $staff=User::factory()->create(['role'=>'staff','is_active'=>true]);
    $registration=app(EventRegistrationService::class)->registerParticipant($attendee,$event->id,$tier->id);
    $code=$registration->ticket->ticket_code;
    expect(strlen($registration->ticket->qr_code))->toBeLessThan(255);
    Storage::disk('public')->assertExists($registration->ticket->qr_code);
    app(AttendanceService::class)->checkIn($code,$staff);
    expect(fn()=>app(AttendanceService::class)->checkIn($code,$staff))->toThrow(ValidationException::class);
    expect($registration->ticket->fresh()->attendance()->count())->toBe(1);
});
