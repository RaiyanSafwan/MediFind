<?php
namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    private function shops(Request $r)
    {
        $shops = $r->user()->pickupPharmacies();
        abort_unless($shops->exists(),403);
        return $shops;
    }

    private function items(Request $r)
    {
        return InventoryItem::whereIn('pharmacy_id',$this->shops($r)->select('id'))->whereNull('removed_at');
    }

    private function fields(Request $r)
    {
        return $r->validate([
            'medicine_name'=>'required|string|max:255','pack_unit'=>'required|string|max:60',
            'displayed_price'=>'required|numeric|decimal:0,2|min:0|max:99999999.99',
            'available_quantity'=>'required|integer|min:0|max:2147483647',
        ]);
    }

    public function index(Request $r)
    {
        return view('inventory.index',['shops'=>$this->shops($r)->get(),'items'=>$this->items($r)->with('pharmacy')->orderBy('medicine_name')->orderBy('id')->paginate(25)]);
    }

    public function store(Request $r)
    {
        $r->validate(['pharmacy_id'=>'required|integer']);
        $shop=$this->shops($r)->findOrFail($r->integer('pharmacy_id'));
        InventoryItem::forceCreate($this->fields($r)+['pharmacy_id'=>$shop->id]);
        return to_route('inventory.index')->with('success','Listing added.');
    }

    public function edit(Request $r,int $id)
    {
        return view('inventory.edit',['item'=>$this->items($r)->findOrFail($id)]);
    }

    public function save(Request $r,int $id)
    {
        $query=$this->items($r)->whereKey($id);
        (clone $query)->firstOrFail();
        $r->validate(['revision'=>'required|integer|min:0']);
        $data=$r->isMethod('delete') ? ['removed_at'=>now()] : $this->fields($r);
        $ok=$query->where('revision',$r->integer('revision'))->update($data+['revision'=>DB::raw('revision + 1')]);
        return $ok ? to_route('inventory.index')->with('success','Inventory updated.') : to_route('inventory.index')->withErrors(['revision'=>'The listing changed. Review its latest values.']);
    }

    public function catalog(Request $r)
    {
        abort_unless($r->user()->role==='customer',403);
        return view('inventory.catalog',['items'=>InventoryItem::whereNull('removed_at')->whereHas('pharmacy',fn($q)=>$q->where('status','approved'))->with('pharmacy')->orderBy('medicine_name')->paginate(25)]);
    }

    public function submit(Request $r,int $id)
    {
        abort_unless($r->user()->role==='customer',403);
        $r->validate(['quantity'=>'required|integer|min:1|max:2147483647']);
        DB::transaction(function() use($r,$id){
            InventoryItem::whereNull('removed_at')->whereHas('pharmacy',fn($q)=>$q->where('status','approved'))->lockForUpdate()->findOrFail($id);
            \App\Models\PickupRequest::forceCreate(['inventory_item_id'=>$id,'customer_id'=>$r->user()->id,'requested_quantity'=>$r->integer('quantity')]);
        });
        return to_route('pickups.mine')->with('success','Pickup request submitted.');
    }
}
