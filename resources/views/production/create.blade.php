@extends('layouts.app')

@section('title', 'Production | New Production Order (Mockup)')

@section('content')

{{--
  ═══════════════════════════════════════════════════════════════════════
  PHASE 1 — WIREFRAME / MOCKUP ONLY. Not wired to any backend.
  See app/Http/Controllers/ProductionMockupController.php for the full
  phase plan. This screen = Step 1 of the Production flow: raw material
  (gold / diamond / stone) is issued to a karigar/CMT contractor. On a
  real save (Phase 3+), this would move that inventory from "In Stock"
  to "In Production / WIP" and create the Production Order record.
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
          <h2 class="card-title">New Production Order — Issue to Karigar</h2>
          <span class="badge bg-warning text-dark">Status: Draft (not saved)</span>
        </header>

        <div class="card-body">

          {{-- HEADER --}}
          <div class="row mb-5">
            <div class="col-md-2">
              <label>Order No.</label>
              <input type="text" class="form-control" value="PRO-00003 (auto)" readonly>
            </div>

            <div class="col-md-2">
              <label>Order Date</label>
              <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-2">
              <label class="fw-bold">Order Type</label>
              <select class="form-control border-primary">
                <option>New Manufacturing</option>
                <option>Repair</option>
                <option>Polish / Refinish</option>
                <option>Resize</option>
              </select>
            </div>

            <div class="col-md-3">
              <label>Karigar / CMT Contractor</label>
              <select class="form-control select2-js">
                <option value="">Select Karigar</option>
                @foreach ($karigars as $k)
                  <option value="{{ $k['id'] }}">{{ $k['name'] }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-3">
              <label>Expected Completion Date</label>
              <input type="date" class="form-control">
            </div>

            <div class="col-md-4 mt-2">
              <label>Reference Design Code</label>
              <input type="text" class="form-control" placeholder="e.g. DC-1042">
            </div>

            <div class="col-md-4 mt-2">
              <label>Attachments</label>
              <input type="file" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png">
            </div>

            <div class="col-md-4 mt-2">
              <label>Manufacturing Instructions / Remarks</label>
              <textarea class="form-control" rows="1" placeholder="Special design requirements, instructions to karigar, etc."></textarea>
            </div>
          </div>

          {{-- RAW MATERIAL ISSUED TABLE --}}
          <section class="card">
            <header class="card-header d-flex justify-content-between align-items-center">
              <h2 class="card-title">Raw Material Issued</h2>
              <small class="text-muted">Gold, Diamond and Stone are tracked as separate, individually-costed lines (unlike Purchase/Sale, where they sit inside one finished-item line).</small>
            </header>
            <div class="table-responsive">
              <table class="table table-bordered table-sm" id="MaterialTable">
                <thead class="table-light">
                  <tr>
                    <th width="9%">Material Type</th>
                    <th width="10%">Description / Item Ref</th>
                    <th>Category</th>
                    <th>Shape</th>
                    <th>Purity / Quality / Clarity</th>
                    <th>Qty (pcs)</th>
                    <th>Weight (g) / Size (ct)</th>
                    <th>Rate (per g / ct)</th>
                    <th>Value</th>
                    <th width="5%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  {{-- Sample row 1 — GOLD --}}
                  <tr>
                    <td>
                      <select class="form-control">
                        <option selected>Gold</option>
                        <option>Diamond</option>
                        <option>Stone</option>
                      </select>
                    </td>
                    <td><input type="text" class="form-control" value="22K raw gold for ring"></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td>
                      <select class="form-control">
                        <option selected>22K (0.9167)</option>
                        <option>21K (0.875)</option>
                        <option>18K (0.750)</option>
                      </select>
                    </td>
                    <td><input type="number" class="form-control" value="1"></td>
                    <td><input type="number" step="any" class="form-control" value="12.500"></td>
                    <td><input type="number" step="any" class="form-control" value="225.50"></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="2581.57" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                  </tr>

                  {{-- Sample row 2 — DIAMOND --}}
                  <tr>
                    <td>
                      <select class="form-control">
                        <option>Gold</option>
                        <option selected>Diamond</option>
                        <option>Stone</option>
                      </select>
                    </td>
                    <td><input type="text" class="form-control" value="Centre stone"></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td>
                      <select class="form-control">
                        <option selected>Round</option>
                        <option>Oval</option>
                        <option>Princess</option>
                        <option>Pear</option>
                        <option>Cushion</option>
                      </select>
                    </td>
                    <td><input type="text" class="form-control" value="VS1 / F"></td>
                    <td><input type="number" class="form-control" value="1"></td>
                    <td><input type="number" step="any" class="form-control" value="0.45"></td>
                    <td><input type="number" step="any" class="form-control" value="1800"></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="810.00" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                  </tr>

                  {{-- Sample row 3 — STONE (new: with its own category, per client's reference costing sheet) --}}
                  <tr>
                    <td>
                      <select class="form-control">
                        <option>Gold</option>
                        <option>Diamond</option>
                        <option selected>Stone</option>
                      </select>
                    </td>
                    <td><input type="text" class="form-control" value="Side stones"></td>
                    <td>
                      <select class="form-control">
                        <option value="">Select Stone Category</option>
                        @foreach ($stoneCategories as $sc)
                          <option value="{{ $sc['id'] }}" {{ $sc['name'] === 'Ruby' ? 'selected' : '' }}>{{ $sc['name'] }}</option>
                        @endforeach
                      </select>
                    </td>
                    <td>
                      <select class="form-control">
                        <option selected>Oval</option>
                        <option>Round</option>
                        <option>Emerald Cut</option>
                        <option>Marquise</option>
                      </select>
                    </td>
                    <td><input type="text" class="form-control" placeholder="e.g. clarity / origin"></td>
                    <td><input type="number" class="form-control" value="1"></td>
                    <td><input type="number" step="any" class="form-control" value="7.53"></td>
                    <td><input type="number" step="any" class="form-control" value="10800"></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="81324.00" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                  </tr>
                </tbody>
              </table>
              <button type="button" class="btn btn-outline-primary" onclick="alert('Wireframe only — row-adding becomes real in Phase 2 (Front-end).')">+ Add Material</button>
            </div>
          </section>

          {{-- SUMMARY --}}
          <div class="row mt-5 mb-3">
            <div class="col-md-3">
              <label>Total Gold Value Issued</label>
              <input type="text" class="form-control text-primary fw-bold" value="2,581.57" readonly>
            </div>
            <div class="col-md-3">
              <label>Total Diamond Value Issued</label>
              <input type="text" class="form-control text-warning fw-bold" value="810.00" readonly>
            </div>
            <div class="col-md-3">
              <label>Total Stone Value Issued</label>
              <input type="text" class="form-control text-info fw-bold" value="81,324.00" readonly>
            </div>
            <div class="col-md-3">
              <label>Total Raw Material Value Issued</label>
              <input type="text" class="form-control text-danger fw-bold" value="84,715.57" readonly>
            </div>
          </div>

          <div class="alert alert-light border" style="font-size:.85rem;">
            On a real save: this inventory's status changes from <strong>"In Stock"</strong> to <strong>"In Production (WIP)"</strong> against this Order No. and this Karigar — nothing is consumed or costed as a finished item yet. That happens on the <em>Receive from Production</em> screen, once the karigar delivers the finished good back.
          </div>

        </div>

        <footer class="card-footer text-end">
          <button type="button" class="btn btn-success" onclick="alert('Wireframe only — nothing is saved yet. This becomes real in Phase 3 (CRUD).')">
            <i class="fas fa-save"></i> Issue to Production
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
