@extends('layouts.admin')


@section('styles')

<style>
.inv-page{height:100%;overflow:auto;background:#f5f7fc;color:#151c2b;padding:16px}
.inv-head,.inv-card-head,.inv-actions{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.inv-head{margin-bottom:16px}.inv-head h1{font-size:26px;line-height:1.2;font-weight:800;margin:0}.inv-head p{margin:4px 0 0;font-size:14px;color:#43516a}
.inv-button,.inv-control{min-height:38px;border-radius:10px;padding:8px 12px;font-size:13px;background:white;border:1px solid #dce4f1;color:#182236}
.inv-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:700}
.inv-primary{background:#fa2029;border-color:#fa2029;color:white}.inv-primary:hover{background:#dc111a}
.inv-kpis,.inv-grid{display:grid;gap:13px;margin-bottom:13px}
.inv-kpis{grid-template-columns:repeat(5,minmax(0,1fr))}.inv-grid{grid-template-columns:1fr 1fr}.inv-grid-bottom{grid-template-columns:1.2fr 1fr}
.inv-card,.inv-kpi{background:white;border:1px solid #e3e9f3;border-radius:15px;box-shadow:0 3px 8px #273c6509;min-width:0}
.inv-card{padding:14px 16px}.inv-card h2{font-size:18px;font-weight:780;margin:0 0 10px}.inv-card-head a{color:#da1722;font-weight:700;font-size:13px}
.inv-kpi{padding:13px;display:flex;align-items:center;gap:12px;color:#151c2b}.inv-kpi:hover{background:#faffff}
.inv-kpi strong,.inv-kpi small{display:block}.inv-kpi strong{font-size:27px;line-height:1.1}.inv-kpi small{margin-top:4px;font-size:13px}
.inv-icon{width:45px;height:45px;display:grid;place-items:center;flex:none;border-radius:12px;background:var(--inv-tint);color:var(--inv-color)}
.inv-total,.inv-rental{--inv-color:#0878f8;--inv-tint:#e9f4ff}.inv-available{--inv-color:#008e4a;--inv-tint:#e8faf0}
.inv-sold{--inv-color:#e51523;--inv-tint:#ffedef}.inv-outreach{--inv-color:#7930d7;--inv-tint:#f3eafd}
.inv-chart{display:flex;align-items:center;justify-content:center;gap:clamp(12px,2vw,26px);padding:8px 0}
.inv-ring{width:clamp(120px,15vw,228px);aspect-ratio:1;flex:none;display:grid;place-items:center;border-radius:50%}
.inv-ring>div{width:53%;aspect-ratio:1;display:grid;place-content:center;text-align:center;border-radius:50%;background:white;font-weight:600;font-size:13px}.inv-ring strong{font-size:27px;line-height:1.15}
.inv-legend{display:grid;gap:9px;flex:1;font-size:13px}.inv-legend div{display:flex;gap:7px;align-items:center;border-bottom:1px solid #edf1f7;padding-bottom:6px}
.inv-legend i{width:10px;height:10px;border-radius:50%;background:var(--inv-color);flex:none}.inv-legend strong{margin-left:auto;white-space:nowrap}
.inv-table-wrap{overflow-x:auto}.inv-table{width:100%;border-collapse:collapse;font-size:13px;text-align:left;white-space:nowrap}
.inv-table th,.inv-table td{padding:7px 9px;border-bottom:1px solid #edf1f7}.inv-table thead{background:#eef1f8;color:#17243b}
.inv-table tfoot{background:#ffedef;font-weight:750}.inv-table .inv-number{text-align:center;font-variant-numeric:tabular-nums}
.inv-pill{display:inline-block;border-radius:8px;background:var(--inv-tint);color:var(--inv-color);padding:2px 9px;min-width:32px;font-weight:700}
.inv-empty{padding:15px!important;color:#64748b;text-align:center}.inv-field{display:grid;gap:5px;font-size:14px;font-weight:650;max-width:500px;margin-bottom:14px}
.inv-notice{margin-bottom:12px;color:#00834a;font-size:14px}.inv-errors{color:#ba1021;font-size:13px;margin:0 0 12px}
@media(max-width:1100px){.inv-chart{flex-wrap:wrap}.inv-legend{min-width:140px}.inv-kpi{gap:8px;padding:9px}.inv-icon{width:38px;height:38px}}
@media(max-width:880px){.inv-kpis{grid-template-columns:repeat(3,minmax(0,1fr))}.inv-grid,.inv-grid-bottom{grid-template-columns:1fr}}
@media(max-width:510px){.inv-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.inv-page{padding:10px}}

</style>

@endsection


@section('content')

<main class="inv-page">
    
@if (session('status'))
<p class="inv-notice" role="status">{{ session('status') }}
</p>
@endif
    
@if ($errors->any())
        
<ul class="inv-errors" role="alert">
@foreach ($errors->all() as $message)
<li>{{ $message }}
</li>
@endforeach
</ul>
    
@endif
    @yield('inventory')

</main>

@endsection
