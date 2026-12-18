<?php
namespace App\Services;

use App\Models\InventoryItem;
use App\Models\PickupRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Validation\ValidationException;

class PickupUpdates
{
    public function change(int $id,string $event,?User $staff): void
    {
        $attempt=DB::transaction(function() use ($id,$event,$staff) {
            $scope=$staff ? PickupRequest::forReviewer($staff) : PickupRequest::query();
            $p=$scope->lockForUpdate()->findOrFail($id);
            $due=$p->status===PickupRequest::READY && $p->expires_at && now()->gte($p->expires_at);
            if ($event==='expired' && !$due) return null;
            if ($event==='confirmed' && $due) $event='expired';
            $review=in_array($event,[PickupRequest::READY,PickupRequest::DECLINED],true);
            if ($p->status!==($review ? PickupRequest::PENDING : PickupRequest::READY)) {
                throw ValidationException::withMessages(['decision'=>'This pickup has already changed.']);
            }
            if ($event==='confirmed') {
                $item=InventoryItem::lockForUpdate()->findOrFail($p->inventory_item_id);
                if ($item->removed_at || $p->requested_quantity<1 || $item->available_quantity<$p->requested_quantity) {
                    throw ValidationException::withMessages(['decision'=>'An active listing and sufficient stock are required.']);
                }
                $item->available_quantity-=$p->requested_quantity;
                $item->revision++;
                $item->save();
            }
            if ($review) {
                $p->reviewed_by=$staff->id;
                $p->reviewed_at=now();
            }
            if ($event===PickupRequest::READY) $p->expires_at=now()->addHours(48);
            $p->status=$event;
            $p->save();
            return DB::table('pickup_email_attempts')->insertGetId(['pickup_request_id'=>$id,'event'=>$event,
                'state'=>$p->customer->pickup_email_consent ? 'pending':'skipped','created_at'=>now(),'updated_at'=>now()]);
        },3);
        if ($attempt) $this->send($attempt);
    }

    public function send(int $id): void
    {
        $rows=DB::table('pickup_email_attempts')->where('id',$id);
        if (!(clone $rows)->where('state','pending')->update(['state'=>'sending','updated_at'=>now()])) return;
        $a=$rows->first();
        $p=PickupRequest::with('customer')->findOrFail($a->pickup_request_id);
        $result=['state'=>'skipped'];
        if ($p->customer->pickup_email_consent) {
            $key=config('services.resend.key');
            $from=config('services.resend.from');
            $result=['state'=>'failed','detail'=>'Email configuration missing.'];
            if ($key && $from) {
                try {
                    $label=$a->event===PickupRequest::READY ? 'Ready for final stock confirmation' : ucfirst($a->event);
                    $response=Http::withToken($key)->acceptJson()->connectTimeout(3)->timeout(8)
                        ->withHeaders(['Idempotency-Key'=>'medifind-'.substr(hash('sha256',config('app.key')),0,16).'-'.$id.'-'.$a->event])
                        ->post('https://api.resend.com/emails',['from'=>$from,'to'=>[$p->customer->email],
                            'subject'=>'MediFind pickup #'.$p->id.' — '.$label,
                            'text'=>'Your pickup #'.$p->id.' is now marked '.$label.'. See My pickups for details.']);
                    $result=['http_status'=>$response->status(),'state'=>$response->clientError()?'failed':'unknown'];
                    if ($response->successful() && is_string($response->json('id')) && $response->json('id')!=='') {
                        $result['state']='accepted';
                        $result['provider_id']=$response->json('id');
                    }
                } catch(ConnectionException $e) {
                    $result=['state'=>'unknown','detail'=>'Network error or timeout.'];
                }
            }
        }
        $rows->update($result+['updated_at'=>now()]);
    }
}
