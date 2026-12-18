<div class="row g-3">
@foreach(['medicine_name'=>'Medicine name','pack_unit'=>'Pack unit','displayed_price'=>'Price per pack (BDT)','available_quantity'=>'Available packs'] as $field=>$label)
<div class="col-md-3"><label class="form-label" for="{{ $field }}">{{ $label }}</label>
<input class="form-control" id="{{ $field }}" name="{{ $field }}" value="{{ old($field,$item->$field ?? '') }}"
@if(in_array($field,['displayed_price','available_quantity'])) type="number" min="0" step="{{ $field==='displayed_price'?'0.01':'1' }}" @endif required></div>
@endforeach
</div>
