<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;


use App\Events\AppointmentCanceled;
use App\Models\Notification;

class SendAppointmentCanceledNotification
{
    /**
     * Handle the event.
     *
     * @param  AppointmentCanceled  $event
     * @return void
     */
    public function handle(AppointmentCanceled $event)
    {
        $appointment = $event->appointment;

        // Send notification to the student
        Notification::create([
            'user_id' => $appointment->etudiant_id,
            'title' => 'Appointment Canceled',
            'body' => 'Your appointment with ' . $appointment->conseiller->name . ' on ' . $appointment->date . ' at ' . $appointment->time . ' has been canceled.',
            'date' => $appointment->date,
            'time' => $appointment->time,
        ]);

        // Send notification to the counselor
        Notification::create([
            'user_id' => $appointment->cons_id,
            'title' => 'Appointment Canceled',
            'body' => 'Your appointment with ' . $appointment->etudiant->name . ' on ' . $appointment->date . ' at ' . $appointment->time . ' has been canceled.',
            'date' => $appointment->date,
            'time' => $appointment->time,
        ]);
    }
}
