<?php
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

class LocationController extends Controller
{
    public function update(Request $request)
    {
        $location = Location::updateOrCreate(
            ['user_id' => $request->user_id],
            ['latitude' => $request->latitude, 'longitude' => $request->longitude]
        );

        Broadcast::channel('location.' . $request->user_id, function ($user) {
            return true;
        });

        broadcast(new \App\Events\LocationUpdated($location))->toOthers();

        return response()->json(['success' => true]);
    }
}