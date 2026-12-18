@extends('layouts.app')

@section('title', 'Production | All Production Orders (Mockup)')

@section('content')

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
        <h2 class="card-title mb-0">All Production Orders</h2>
        <a href="{{ route('production.create') }}" class="btn btn-primary">
          <i class="fas fa-plus"></i> New Production Order
        </a>
      </header>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Order No.</th>
                <th>Order Date</th>
                <th>Karigar / CMT</th>
                <th>Order Type</th>
                <th>Jewelry Type / Article</th>
                <th>Design Code</th>
                <th>Expected Date</th>
                <th>Status</th>
                <th class="text-end">Raw Value Issued</th>
                <th class="text-end">Finished Goods Cost</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($orders as $i => $o)
                @php
                  $rawTotal = collect($o['raw_material'])->sum('value');
                  $statusColor = match ($o['status']) {
                      'Completed' => 'success',
                      'Partially Received' => 'info',
                      'Issued - Pending Production' => 'warning',
                      default => 'secondary',
                  };
                @endphp
                <tr>
                  <td>{{ $i + 1 }}</td>
                  <td><span class="fw-bold text-primary">{{ $o['order_no'] }}</span></td>
                  <td>{{ \Carbon\Carbon::parse($o['order_date'])->format('d M Y') }}</td>
                  <td>{{ $o['karigar'] }}</td>
                  <td>{{ $o['order_type'] }}</td>
                  <td>{{ $o['item_category'] ?? '—' }}</td>
                  <td>{{ $o['design_code'] }}</td>
                  <td>{{ \Carbon\Carbon::parse($o['expected_date'])->format('d M Y') }}</td>
                  <td><span class="badge bg-{{ $statusColor }}">{{ $o['status'] }}</span></td>
                  <td class="text-end fw-semibold">{{ number_format($rawTotal, 2) }} <small class="text-muted">AED</small></td>
                  <td class="text-end fw-semibold">
                    {{ $o['totals'] ? number_format($o['totals']['finished_cost'], 2) . ' AED' : '—' }}
                  </td>
                  <td class="text-center" style="white-space:nowrap;">
                    <a href="{{ route('production.show', $o['id']) }}" class="text-primary" title="View"><i class="fas fa-eye"></i></a>
                    @if($o['status'] !== 'Completed')
                      <a href="{{ route('production.receive') }}" class="text-success" title="Receive From Production"><i class="fas fa-truck-loading"></i></a>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </div>
</div>
@endsection
