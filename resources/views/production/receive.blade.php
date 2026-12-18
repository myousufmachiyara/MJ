@extends('layouts.app')

@section('title', 'Production | Receive From Production (Mockup)')

@section('content')

{{--
  ═══════════════════════════════════════════════════════════════════════
  PHASE 1 — WIREFRAME / MOCKUP ONLY. Not wired to any backend.
  Step 2 of the Production flow: the karigar/CMT delivers finished
  goods back. On a real save (Phase 4), this would:
    - Remove the actually-consumed raw material (incl. wastage) from
      the "In Production / WIP" bucket for this order.
    - Add the finished good into regular sellable inventory, under its
      OWN "PO-" item code (fix #4) — a separate numbering series from
      Purchase's own item codes, so the two can never collide.
    - Post the CM/making cost owed to Payables for this karigar.
    - Set the finished good's cost = raw material consumed + CM cost.

  THIS REVISION (client feedback round 1) also splits Purity / Clarity /
  Quality into three columns (fix #3) instead of one combined field.
  ═══════════════════════════════════════════════════════════════════════
--}}

<div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
  <i class="fas fa-drafting-compass"></i>
  <div>
    <strong>Wireframe / Mockup — Phase 1 of 4.</strong>
    This screen is for reviewing the fields and layout only. Nothing typed here is saved yet.
  </div>
</div>

<div class="row">
  <div class="col">
    <form onsubmit="return false;">

      <section class="card">
        <header class="card-header d-flex justify-content-between align-items-center">
          <h2 class="card-title">Receive From Production</h2>
          <span class="badge bg-warning text-dark">Status: Draft (not saved)</span>
        </header>

        <div class="card-body">

          {{-- HEADER --}}
          <div class="row mb-5">
            <div class="col-md-3">
              <label>Production Order No.</label>
              <select class="form-control select2-js">
                <option value="">Select Order</option>
                @foreach ($productionOrders as $po)
                  <option value="{{ $po['id'] }}">{{ $po['order_no'] }} — {{ $po['karigar'] }} ({{ $po['date'] }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2">
              <label>Karigar / CMT Contractor</label>
              <input type="text" class="form-control bg-light" value="Rashid Karigar Works" readonly>
            </div>
            <div class="col-md-2">
              <label>Receipt Date</label>
              <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-2">
              <label>Receipt Status</label>
              <select class="form-control">
                <option>Fully Received</option>
                <option>Partially Received</option>
              </select>
            </div>
          </div>

          {{-- RAW MATERIAL: ISSUED vs CONSUMED vs WASTAGE --}}
          <section class="card">
            <header class="card-header">
              <h2 class="card-title">Raw Material — Consumption &amp; Wastage</h2>
            </header>
            <div class="table-responsive">
              <table class="table table-bordered table-sm">
                <thead class="table-light">
                  <tr>
                    <th>Material</th>
                    <th class="text-end">Issued</th>
                    <th class="text-end">Consumed<br><small class="text-muted">(in finished good)</small></th>
                    <th class="text-end">Wastage<br><small class="text-muted">(Issued − Consumed)</small></th>
                    <th class="text-end">Wastage Value</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Gold (g)</td>
                    <td class="text-end">12.500</td>
                    <td class="text-end"><input type="number" step="any" class="form-control form-control-sm text-end" value="12.100"></td>
                    <td class="text-end bg-light">0.400</td>
                    <td class="text-end bg-light">90.20</td>
                  </tr>
                  <tr>
                    <td>Diamond (ct)</td>
                    <td class="text-end">0.450</td>
                    <td class="text-end"><input type="number" step="any" class="form-control form-control-sm text-end" value="0.450"></td>
                    <td class="text-end bg-light">0.000</td>
                    <td class="text-end bg-light">0.00</td>
                  </tr>
                  <tr>
                    <td>Stone — Ruby (ct)</td>
                    <td class="text-end">7.530</td>
                    <td class="text-end"><input type="number" step="any" class="form-control form-control-sm text-end" value="7.300"></td>
                    <td class="text-end bg-light">0.230</td>
                    <td class="text-end bg-light">2,484.00</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          {{-- FINISHED GOODS RECEIVED --}}
          <section class="card mt-3">
            <header class="card-header d-flex justify-content-between align-items-center">
              <h2 class="card-title">Finished Goods Received</h2>
              <small class="text-muted">Item Code is auto-generated — its own "PO-" series, never shared with Purchase's item codes.</small>
            </header>
            <div class="table-responsive">
              <table class="table table-bordered table-sm">
                <thead class="table-light">
                  <tr>
                    <th width="6%">Item Code</th>
                    <th width="9%">Item Name</th>
                    <th>Jewelry Type / Article</th>
                    <th>Design Code</th>
                    <th>Design Details</th>
                    <th width="6%">Gross Wt (g)</th>
                    <th>Purity</th>
                    <th width="6%">Purity Wt (g)</th>
                    <th>Clarity</th>
                    <th>Quality</th>
                    <th width="4%">Qty</th>
                    <th>Raw Consumed Value<br><small class="text-muted">(Mat + Dia + Stone)</small></th>
                    <th>CM / Making Rate</th>
                    <th>CM / Making Value</th>
                    <th>Item Cost<br><small class="text-muted">(Raw + CM)</small></th>
                    <th width="5%">Img</th>
                    <th width="4%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><input type="text" class="form-control bg-light fw-bold text-primary" value="{{ $nextItemCode }} (auto)" readonly></td>
                    <td><input type="text" class="form-control" value="Ruby Ring - RR1042"></td>
                    <td>
                      <select class="form-control">
                        <option value="">Select Jewelry Type</option>
                        @foreach ($categories as $cat)
                          <option value="{{ $cat['id'] }}" {{ $cat['name'] === 'Ring' ? 'selected' : '' }}>{{ $cat['name'] }}</option>
                        @endforeach
                      </select>
                    </td>
                    <td><input type="text" class="form-control" value="DC-1042"></td>
                    <td><input type="text" class="form-control" value="Solitaire ring, round brilliant centre diamond, oval ruby side stones"></td>
                    <td><input type="number" step="any" class="form-control" value="4.800"></td>
                    <td>
                      <select class="form-control">
                        <option selected>22K (0.9167)</option>
                        <option>21K (0.875)</option>
                        <option>18K (0.750)</option>
                      </select>
                    </td>
                    <td><input type="number" step="any" class="form-control bg-light" value="4.400" readonly></td>
                    <td><input type="text" class="form-control" value="VS1" placeholder="e.g. VS1"></td>
                    <td><input type="text" class="form-control" value="F Color" placeholder="e.g. F Color / AAA"></td>
                    <td><input type="number" class="form-control" value="1"></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="83,015.57" readonly></td>
                    <td><input type="number" step="any" class="form-control" value="500"></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="500.00" readonly></td>
                    <td><input type="number" step="any" class="form-control bg-light text-danger fw-bold" value="83,515.57" readonly></td>
                    <td><input type="file" class="form-control form-control-sm" accept="image/*"></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                  </tr>
                </tbody>
              </table>
              <button type="button" class="btn btn-outline-primary" onclick="alert('Wireframe only — row-adding becomes real in Phase 2 (Front-end), and will auto-assign the next PO- item code.')">+ Add Finished Item</button>
            </div>
          </section>

          {{-- COSTING & PAYABLE SUMMARY --}}
          <div class="row mt-5 mb-3">
            <div class="col-md-3">
              <label>Total Raw Material Consumed</label>
              <input type="text" class="form-control text-primary fw-bold" value="83,015.57" readonly>
            </div>
            <div class="col-md-3">
              <label>Total Wastage Value <small class="text-muted">(info only)</small></label>
              <input type="text" class="form-control text-muted" value="2,574.20" readonly>
            </div>
            <div class="col-md-3">
              <label>Total CM / Making Cost<br><small class="text-muted">(→ Payable to Karigar)</small></label>
              <input type="text" class="form-control text-warning fw-bold" value="500.00" readonly>
            </div>
            <div class="col-md-3">
              <label>Total Finished Goods Cost<br><small class="text-muted">(→ added to Inventory)</small></label>
              <input type="text" class="form-control text-danger fw-bold" value="83,515.57" readonly>
            </div>
          </div>

          <div class="alert alert-light border" style="font-size:.85rem;">
            On a real save (Phase 4): the consumed raw material + wastage leave the karigar's WIP bucket for this order, the finished good(s) above are added to sellable inventory under their own <strong>{{ $nextItemCode }}</strong>-style item code at the Item Cost shown (raw material consumed + CM cost — the system already knows the raw cost from Purchase, so nothing here is guessed), and the CM/Making Cost becomes a <strong>Payable</strong> entry against this karigar (same place vendor payables already show, e.g. in Vouchers / Accounts).
          </div>

        </div>

        <footer class="card-footer text-end">
          <button type="button" class="btn btn-outline-secondary me-2" onclick="alert('Wireframe only.')">
            Save as Draft
          </button>
          <button type="button" class="btn btn-success" onclick="alert('Wireframe only — nothing is saved yet. This becomes real in Phase 4 (Accounting integration).')">
            <i class="fas fa-save"></i> Complete &amp; Post to Inventory / Ledger
          </button>
        </footer>
      </section>
    </form>
  </div>
</div>

<script>
  $(function () { $('.select2-js').select2({ width: '100%' }); });
</script>
@endsection
