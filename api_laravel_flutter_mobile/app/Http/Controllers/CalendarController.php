<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calendar;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index($conseiller_id)
    {
        $calendar = Calendar::where('user_id', $conseiller_id)->first();
        if (!$calendar) {
            return response()->json(['error' => 'Calendar not found'], 404);
        }
        return response()->json($calendar);
    }

    public function fetchCalendarData($conseiller_id)
    {
        $calendar = Calendar::where('user_id', $conseiller_id)->first();
        if (!$calendar) {
            $calendar = $this->createDefaultCalendar($conseiller_id);
        }

        return response()->json($calendar->dates);
    }

    public function createDefaultCalendar($userId)
    {
        $defaultCalendarData = [];
        $startDate = Carbon::now();
        $endDate = Carbon::createFromDate($startDate->year, 12, 31);

        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            if (!isset($defaultCalendarData[$formattedDate])) {
                $defaultCalendarData[$formattedDate] = [];
            }
            for ($hour = 8; $hour <= 13; $hour++) {
                $defaultCalendarData[$formattedDate]["$hour:00"] = false;
            }
        }

        $calendar = Calendar::create([
            'user_id' => $userId,
            'dates' => $defaultCalendarData,
        ]);

        return $calendar;
    }

    public function removePastDays($conseiller_id)
    {
        $calendar = Calendar::where('user_id', $conseiller_id)->first();
        if ($calendar) {
            $now = Carbon::now();
            $dates = collect($calendar->dates);
            $filteredDates = $dates->filter(function ($value, $key) use ($now) {
                return Carbon::parse($key)->gte($now);
            });

            $calendar->dates = $filteredDates;
            $calendar->save();
        }

        return response()->json(['message' => 'Past dates removed.']);
    }

    public function updateCalendar(Request $request, $conseiller_id)
    {
        $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'timeSlots' => 'required|array',
        ]);

        $calendar = Calendar::where('user_id', $conseiller_id)->first();
        if ($calendar) {
            $dates = $calendar->dates;
            $dates[$request->date] = $request->timeSlots;

            $calendar->dates = $dates;
            $calendar->save();

            return response()->json(['message' => 'Calendar updated successfully']);
        }

        return response()->json(['error' => 'Calendar not found'], 404);
    }
    public function updateReservation(Request $request, $conseiller_id)
{
    $request->validate([
        'date' => 'required|date_format:Y-m-d',
        'time' => 'required|string',
    ]);

    $calendar = Calendar::where('user_id', $conseiller_id)->first();
    if ($calendar) {
        $dates = $calendar->dates;
        if (isset($dates[$request->date][$request->time])) {
            // Toggle reservation status: if true, set to false; if false, set to true
            $dates[$request->date][$request->time] = !$dates[$request->date][$request->time]; 
            $calendar->dates = $dates; 
            $calendar->save();
            return response()->json(['message' => 'Reservation updated successfully']);
        } else {
            return response()->json(['error' => 'Time slot not found'], 404);
        }
    }

    return response()->json(['error' => 'Calendar not found'], 404);
}

}
