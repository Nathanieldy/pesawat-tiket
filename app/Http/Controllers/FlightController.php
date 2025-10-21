<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        $query = Flight::query();

        if ($request->from) {
            $query->where('departure_city', $request->from);
        }

        if ($request->to) {
            $query->where('arrival_city', $request->to);
        }

        $flights = $query->get();
        $departureCities = Flight::select('departure_city')->distinct()->pluck('departure_city');
        $arrivalCities = Flight::select('arrival_city')->distinct()->pluck('arrival_city');

        return view('flights.index', compact('flights', 'departureCities', 'arrivalCities'));
    }
}