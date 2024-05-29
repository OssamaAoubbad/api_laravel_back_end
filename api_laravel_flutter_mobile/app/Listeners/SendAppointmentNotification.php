<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;


use App\Events\AppointmentCreated;
use App\Models\Notification;


class SendAppointmentNotification
{
    /**
     * Handle the event.
     *
     * @param  AppointmentCreated  $event
     * @return void
     */
    public function handle(AppointmentCreated $event)
    {
        $appointment = $event->appointment;

        // Send notification to the student
        Notification::create([
            'user_id' => $appointment->etudiant_id,
            'title' => 'New Appointment Scheduled',
            'body' => 'Your appointment with ' . $appointment->conseiller->name . ' is scheduled for ' . $appointment->date . ' at ' . $appointment->time,
            'date' => $appointment->date,
            'time' => $appointment->time,
        ]);

        // Send notification to the counselor
        Notification::create([
            'user_id' => $appointment->cons_id,
            'title' => 'New Appointment Scheduled',
            'body' => 'You have a new appointment with ' . $appointment->etudiant->name . ' on ' . $appointment->date . ' at ' . $appointment->time,
            'date' => $appointment->date,
            'time' => $appointment->time,
        ]);
    }
}
