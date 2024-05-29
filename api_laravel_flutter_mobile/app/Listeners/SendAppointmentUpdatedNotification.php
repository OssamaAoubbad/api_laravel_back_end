<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;



use App\Events\AppointmentUpdated;
use App\Models\Notification;

class SendAppointmentUpdatedNotification
{
    /**
     * Handle the event.
     *
     * @param  AppointmentUpdated  $event
     * @return void
     */
    public function handle(AppointmentUpdated $event)
    {
        $appointment = $event->appointment;

        // Send notification to the student
        Notification::create([
            'user_id' => $appointment->etudiant_id,
            'title' => 'Appointment Updated',
            'body' => 'Your appointment with ' . $appointment->conseiller->name . ' has been updated to ' . $appointment->date . ' at ' . $appointment->time,
            'date' => $appointment->date,
            'time' => $appointment->time,
        ]);

        // Send notification to the counselor
        Notification::create([
            'user_id' => $appointment->cons_id,
            'title' => 'Appointment Updated',
            'body' => 'Your appointment with ' . $appointment->etudiant->name . ' has been updated to ' . $appointment->date . ' at ' . $appointment->time,
            'date' => $appointment->date,
            'time' => $appointment->time,
        ]);
    }
}
