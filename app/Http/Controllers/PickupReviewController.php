<?php

namespace App\Http\Controllers;

use App\Models\PickupRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PickupReviewController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->pickupPharmacies()->exists(), 403);

        $pickups = PickupRequest::forReviewer($user)
            ->with(['inventoryItem.pharmacy', 'customer', 'attempts'])
            ->orderByRaw('case when status = ? then 0 else 1 end', [PickupRequest::PENDING])
            ->orderByDesc('id')
            ->simplePaginate(20);

        return view('pickups.staff', compact('pickups'));
    }

    public function review(Request $request, int $id)
    {
        $user = $request->user();
        $scope = PickupRequest::forReviewer($user);
        (clone $scope)->findOrFail($id);

        $data = $request->validate([
            'decision' => ['required', Rule::in([PickupRequest::DECLINED, PickupRequest::READY])],
        ]);

        app(\App\Services\PickupUpdates::class)->change($id,$data['decision'],$user);
        return redirect()->route('pickups.staff')->with('success', 'Pickup request #'.$id.' reviewed.');
    }

    public function confirm(Request $request,int $id)
    {
        app(\App\Services\PickupUpdates::class)->change($id,'confirmed',$request->user());
        return to_route('pickups.staff')->with('success','Pickup updated.');
    }

    public function consent(Request $request)
    {
        $user=$request->user();
        abort_unless($user->role==='customer',403);
        $request->validate(['consent'=>'required|boolean']);
        $user->pickup_email_consent=$request->boolean('consent');
        $user->save();
        return to_route('pickups.mine')->with('success','Preference saved.');
    }

    public function mine(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'customer', 403);

        $pickups = PickupRequest::query()->where('customer_id', $user->id)
            ->with(['inventoryItem.pharmacy','attempts'])->orderByDesc('id')->simplePaginate(20);

        return view('pickups.mine', compact('pickups'));
    }
}
