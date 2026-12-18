@extends('layouts.app')

@section('title', 'Production | View Order ' . $order['order_no'] . ' (Mockup)')

@section('content')

@php
  $stages = ['Issued', 'In Production (WIP)', 'Received & Costed', 'Posted to Inventory / Ledger'];
  $currentStage = $order['status'] === 'Completed' ? 3 : 1;
  $statusColor = $order['status'] === 'Completed' ? 'success' : 'warning';
@endphp

<div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
  <i class="fas fa-drafting-compass"></i>
  <div>
    <strong>Wireframe / Mockup — Phase 1 of 4.</strong>
    This screen is for reviewing the fields and layout only. Nothing here is real data.
  </div>
</div>

<div class="row">
  <div class="col">
    <section class="card">
      <header class="card-header d-flex justify-content-between align-items-center">
        <h2 class="card-title mb-0">Production Order — {{ $order['order_no'] }}</h2>
        <span class="badge bg-{{ $statusColor }}">{{ $order['status'] }}</span>
      </header>

      <div class="card-body">

        {{-- FLOW / STAGE TRACKER --}}
        <div class="d-flex justify-content-between mb-5" style="max-width:900px;">
          @foreach ($stages as $i => $stage)
            <div class="text-center" style="flex:1;">
              <div class="rounded-circle d-inline-flex align-items-center justify-content-center
                          {{ $i <= $currentStage ? 'bg-success text-white' : 'bg-light text-muted border' }}"
                   style="width:34px;height:34px;">
                @if($i < $currentStage) <i class="fas fa-check"></i> @else {{ $i + 1 }} @endif
              </div>
              <div class="small mt-1 {{ $i <= $currentStage ? 'fw-bold' : 'text-muted' }}">{{ $stage }}</div>
            </div>
          @endforeach
        </div>

        {{-- HEADER DETAILS --}}
        <div class="row mb-3">
          <div class="col-md-2"><label class="text-muted small d-block">Order Date</label>{{ \Carbon\Carbon::parse($order['order_date'])->format('d M Y') }}</div>
          <div class="col-md-3"><label class="text-muted small d-block">Karigar / CMT</label>{{ $order['karigar'] }}</div>
          <div class="col-md-2"><label class="text-muted small d-block">Order Type</label>{{ $order['order_type'] }}</div>
          <div class="col-md-2"><label class="text-muted small d-block">Design Code</label>{{ $order['design_code'] }}</div>
          <div class="col-md-2"><label class="text-muted small d-block">Expected Date</label>{{ \Carbon\Carbon::parse($order['expected_date'])->format('d M Y') }}</div>
        </div>

        {{-- NEW (fix #1): ITEM / DESIGN DETAILS — what this order is actually making --}}
        <div class="alert alert-primary bg-opacity-10 border-primary mb-4">
          <div class="row">
            <div class="col-md-3"><label class="text-muted small d-block mb-0">Jewelry Type / Article</label><strong>{{ $order['item_category'] }}</strong></div>
            <div class="col-md-9"><label class="text-muted small d-block mb-0">Design Details</label>{{ $order['design_details'] }}</div>
          </div>
        </div>

        {{-- STAGE 1: RAW MATERIAL ISSUED --}}
        <section class="card">
          <header class="card-header"><h2 class="card-title">Raw Material Issued <small class="text-muted">(sourced from inventory)</small></h2></header>
          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <thead class="table-light">
                <tr>
                  <th>Item Code</th><th>Material</th><th>Description</th><th>Category</th><th>Shape</th>
                  <th>Purity</th><th>Clarity</th><th>Quality</th><th>Cert. No.</th>
                  <th class="text-end">Qty</th>
                  <th class="text-end">Weight (g/ct)</th><th>Size (mm)</th><th class="text-end">Rate</th><th class="text-end">Value</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($order['raw_material'] as $m)
                  <tr>
                    <td class="text-primary fw-bold">{{ $m['item_code'] ?? '—' }}</td>
                    <td>{{ $m['type'] }}</td>
                    <td>{{ $m['desc'] }}</td>
                    <td>{{ $m['category'] }}</td>
                    <td>{{ $m['shape'] }}</td>
                    <td>{{ $m['purity'] ?? '—' }}</td>
                    <td>{{ $m['clarity'] ?? '—' }}</td>
                    <td>{{ $m['quality'] ?? '—' }}</td>
                    <td>{{ $m['certificate_no'] ?? '—' }}</td>
                    <td class="text-end">{{ $m['qty'] }}</td>
                    <td class="text-end">{{ number_format($m['weight'], 3) }}</td>
                    <td>{{ $m['size'] ?? '—' }}</td>
                    <td class="text-end">{{ number_format($m['rate'], 2) }}</td>
                    <td class="text-end fw-semibold">{{ number_format($m['value'], 2) }}</td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot class="table-light fw-bold">
                <tr>
                  <td colspan="13" class="text-end">Total Raw Material Value Issued</td>
                  <td class="text-end">{{ number_format(collect($order['raw_material'])->sum('value'), 2) }}</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </section>

        @if($order['status'] === 'Completed')
          {{-- STAGE 2: CONSUMPTION & WASTAGE --}}
          <section class="card mt-3">
            <header class="card-header"><h2 class="card-title">Raw Material — Consumption &amp; Wastage</h2></header>
            <div class="table-responsive">
              <table class="table table-bordered table-sm mb-0">
                <thead class="table-light">
                  <tr><th>Material</th><th class="text-end">Issued</th><th class="text-end">Consumed</th><th class="text-end">Wastage</th><th class="text-end">Wastage Value</th></tr>
                </thead>
                <tbody>
                  @foreach ($order['consumption'] as $c)
                    <tr>
                      <td>{{ $c['material'] }}</td>
                      <td class="text-end">{{ number_format($c['issued'], 3) }}</td>
                      <td class="text-end">{{ number_format($c['consumed'], 3) }}</td>
                      <td class="text-end">{{ number_format($c['wastage'], 3) }}</td>
                      <td class="text-end">{{ number_format($c['wastage_value'], 2) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </section>

          {{-- STAGE 3: FINISHED GOODS + COSTING --}}
          <section class="card mt-3">
            <header class="card-header"><h2 class="card-title">Finished Goods Received</h2></header>
            <div class="table-responsive">
              <table class="table table-bordered table-sm mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Item Code</th><th>Item</th><th>Jewelry Type</th><th>Design Code</th><th>Design Details</th>
                    <th class="text-end">Gross Wt</th>
                    <th>Purity</th><th class="text-end">Purity Wt</th><th class="text-end">Qty</th>
                    <th class="text-end">Raw Consumed Value</th><th class="text-end">CM Rate</th>
                    <th class="text-end">CM Value</th><th class="text-end">Item Cost</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($order['finished_goods'] as $f)
                    <tr>
                      <td class="text-primary fw-bold">{{ $f['item_code'] ?? '—' }}</td>
                      <td>{{ $f['item'] }}</td>
                      <td>{{ $f['category'] }}</td>
                      <td>{{ $f['design_code'] }}</td>
                      <td class="small">{{ $f['design_details'] ?? '—' }}</td>
                      <td class="text-end">{{ number_format($f['gross_wt'], 3) }}</td>
                      <td>{{ $f['purity'] }}</td>
                      <td class="text-end">{{ number_format($f['purity_wt'], 3) }}</td>
                      <td class="text-end">{{ $f['qty'] }}</td>
                      <td class="text-end">{{ number_format($f['raw_value'], 2) }}</td>
                      <td class="text-end">{{ number_format($f['cm_rate'], 2) }}</td>
                      <td class="text-end">{{ number_format($f['cm_value'], 2) }}</td>
                      <td class="text-end fw-bold text-danger">{{ number_format($f['item_cost'], 2) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </section>

          {{-- FINAL COSTING / PAYABLE SUMMARY --}}
          <div class="row mt-4">
            <div class="col-md-3">
              <label>Total Raw Material Consumed</label>
              <input type="text" class="form-control text-primary fw-bold" value="{{ number_format($order['totals']['raw_consumed'], 2) }}" readonly>
            </div>
            <div class="col-md-3">
              <label>Total Wastage Value <small class="text-muted">(info only)</small></label>
              <input type="text" class="form-control text-muted" value="{{ number_format($order['totals']['wastage_value'], 2) }}" readonly>
            </div>
            <div class="col-md-3">
              <label>CM / Making Cost <small class="text-muted">(→ Payable to Karigar)</small></label>
              <input type="text" class="form-control text-warning fw-bold" value="{{ number_format($order['totals']['cm_cost'], 2) }}" readonly>
            </div>
            <div class="col-md-3">
              <label>Finished Goods Cost <small class="text-muted">(→ added to Inventory)</small></label>
              <input type="text" class="form-control text-danger fw-bold" value="{{ number_format($order['totals']['finished_cost'], 2) }}" readonly>
            </div>
          </div>

          <div class="alert alert-light border mt-3" style="font-size:.85rem;">
            <i class="fas fa-check-circle text-success"></i>
            This order is <strong>Completed</strong>: the finished good above is in sellable inventory under item code <strong>{{ $order['finished_goods'][0]['item_code'] ?? '' }}</strong> at its Item Cost, and {{ number_format($order['totals']['cm_cost'], 2) }} AED is posted as a <strong>Payable</strong> to {{ $order['karigar'] }}.
          </div>
        @else
          <div class="alert alert-light border mt-3" style="font-size:.85rem;">
            <i class="fas fa-hourglass-half text-warning"></i>
            This order is still <strong>with the karigar</strong> — raw material shown above is sitting in "In Production (WIP)", not yet consumed or costed.
            <a href="{{ route('production.receive') }}">Receive it back</a> once the finished good is delivered.
          </div>
        @endif

      </div>

      <footer class="card-footer text-end">
        <a href="{{ route('production.index') }}" class="btn btn-outline-secondary">Back to List</a>
        @if($order['status'] !== 'Completed')
          <a href="{{ route('production.receive') }}" class="btn btn-success"><i class="fas fa-truck-loading"></i> Receive From Production</a>
        @endif
      </footer>
    </section>
  </div>
</div>
@endsection
