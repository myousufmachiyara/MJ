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

  THIS REVISION (client feedback round 1) adds:
   1. An "Item / Design Details" block — what we're actually ordering
      (jewelry type/article + design details), visible from Issue time.
   2. Weight (g/ct) and Size (mm) as two separate columns (previously
      one combined "Weight (g) / Size (ct)" column).
   3. Purity, Clarity and Quality as three separate columns (previously
      one combined "Purity / Quality / Clarity" column).
   5. Raw material rows are now selected FROM INVENTORY via a Scan/Search
      bar (same pattern as Sale Invoice's item search), instead of typed
      free text — so a real save can actually reduce raw stock, and the
      rate/cost is pulled from the item's own known purchase cost.
   7. Selecting an item from inventory also shows its Certificate No.
      (when it has one), same as Purchase Invoice already does.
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
          <div class="row mb-3">
            <div class="col-md-2">
              <label>Order No.</label>
              <input type="text" class="form-control" value="PRO-00004 (auto)" readonly>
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
          </div>

          {{-- NEW (fix #1): ITEM / DESIGN DETAILS — what are we actually ordering --}}
          <section class="card border-primary mb-4">
            <header class="card-header bg-primary bg-opacity-10">
              <h2 class="card-title mb-0">Item / Design Details <small class="text-muted">— what is being made</small></h2>
            </header>
            <div class="card-body">
              <div class="row">
                <div class="col-md-3">
                  <label class="fw-bold">Jewelry Type / Article</label>
                  {{-- FIX: options now come straight from Product Categories
                       (same table/list Purchase already uses), not an
                       invented list. --}}
                  <select class="form-control border-primary select2-js" multiple data-placeholder="Select Jewelry Type / Article">
                    @foreach ($itemCategories as $cat)
                      <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                    @endforeach
                  </select>
                  <small class="text-muted">From Product Categories. Select more than one for a set (e.g. Bracelet + Earing).</small>
                </div>
                <div class="col-md-3">
                  <label>Reference Design Code</label>
                  <input type="text" class="form-control" placeholder="e.g. DC-1042 / SM-00001">
                </div>
                <div class="col-md-6">
                  <label>Design Details</label>
                  <textarea class="form-control" rows="1" placeholder="e.g. Solitaire ring, round brilliant centre stone, pavé shank"></textarea>
                </div>
                <div class="col-md-6 mt-2">
                  <label>Design Reference / Attachments</label>
                  <input type="file" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png">
                  <small class="text-muted">Design sketch, reference photo, or the client's own order sheet.</small>
                </div>
                <div class="col-md-6 mt-2">
                  <label>Manufacturing Instructions / Remarks</label>
                  <textarea class="form-control" rows="1" placeholder="Special instructions to the karigar"></textarea>
                </div>
              </div>
            </div>
          </section>

          {{-- NEW (fixes #5 & #7): SELECT RAW MATERIAL FROM INVENTORY --}}
          <div class="card mb-3">
            <div class="card-body py-2 bg-primary bg-opacity-10">
              <div class="row align-items-end g-3">

                <div class="col-auto d-flex align-items-center">
                  <i class="fas fa-barcode fa-2x text-light me-2"></i>
                  <strong class="text-light">Scan / Search Raw Inventory</strong>
                </div>

                <div class="col-md-4">
                  <label class="text-light small mb-1">Barcode</label>
                  <div class="input-group">
                    <input type="text" id="raw_barcode_scan_input" class="form-control"
                          placeholder="Scan barcode or type &amp; press Enter…" autocomplete="off">
                    <button type="button" class="btn btn-primary fw-bold" onclick="scanRawBarcode()">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                  <small class="text-light">Raw material is always taken FROM existing stock — never typed freely.</small>
                </div>

                <div class="col-md-4" style="position:relative;">
                  <label class="text-light small mb-1">Search by Item Name</label>
                  <input type="text" id="raw_name_search_input" class="form-control"
                        placeholder="Type item name…" autocomplete="off" oninput="searchRawInventory(this.value)">
                  <div id="raw_name_search_results"
                      style="display:none;position:absolute;top:100%;left:0;right:0;z-index:9999;
                              background:#fff;border:1px solid #dee2e6;border-radius:6px;
                              box-shadow:0 4px 12px rgba(0,0,0,.15);max-height:320px;overflow-y:auto;">
                  </div>
                  <small class="text-light">Searches raw Gold / Diamond / Stone inventory (purchased via Purchase module).</small>
                </div>

                <div class="col-md-3">
                  <div id="raw_scan_result" class="alert mb-0 py-2 px-3 d-none" role="alert" style="font-size:.9rem;"></div>
                </div>

              </div>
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
                    <th width="7%">Material Type</th>
                    <th width="6%">Item Code</th>
                    <th width="10%">Description / Item Ref</th>
                    <th>Category</th>
                    <th>Shape</th>
                    <th>Purity</th>
                    <th>Clarity</th>
                    <th>Quality</th>
                    <th width="6%">Cert. No.</th>
                    <th width="5%">Qty (pcs)</th>
                    <th width="7%">Weight (g/ct)</th>
                    <th width="7%">Size (mm)</th>
                    <th>Rate (per g/ct)</th>
                    <th>Value</th>
                    <th width="4%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  {{-- Sample row 1 — GOLD, selected from inventory (barcode MJ-00412) --}}
                  <tr>
                    <td>
                      <select class="form-control" disabled>
                        <option selected>Gold</option>
                      </select>
                    </td>
                    <td><input type="text" class="form-control bg-light" value="MJ-00412" readonly></td>
                    <td><input type="text" class="form-control bg-light" value="22K raw gold for ring" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="text" class="form-control bg-light" value="22K (0.9167)" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="number" class="form-control" value="1"></td>
                    <td><input type="number" step="any" class="form-control" value="12.500"></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="225.50" readonly title="Pulled from this item's known purchase cost"></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="2581.57" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                  </tr>

                  {{-- Sample row 2 — DIAMOND, selected from inventory (barcode MJD-00087, HAS a certificate) --}}
                  <tr>
                    <td>
                      <select class="form-control" disabled>
                        <option selected>Diamond</option>
                      </select>
                    </td>
                    <td><input type="text" class="form-control bg-light" value="MJD-00087" readonly></td>
                    <td><input type="text" class="form-control bg-light" value="Round Diamond 0.45ct" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="text" class="form-control bg-light" value="Round" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="text" class="form-control bg-light" value="VS1" readonly></td>
                    <td><input type="text" class="form-control bg-light" value="F Color" readonly></td>
                    <td><input type="text" class="form-control bg-light text-primary fw-bold" value="GIA 2235577104" readonly></td>
                    <td><input type="number" class="form-control" value="1"></td>
                    <td><input type="number" step="any" class="form-control" value="0.45"></td>
                    <td><input type="text" class="form-control bg-light" value="4.9mm" readonly></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="1800" readonly title="Pulled from this item's known purchase cost"></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="810.00" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                  </tr>

                  {{-- Sample row 3 — STONE, selected from inventory (barcode MJS-00019, has its own category + certificate) --}}
                  <tr>
                    <td>
                      <select class="form-control" disabled>
                        <option selected>Stone</option>
                      </select>
                    </td>
                    <td><input type="text" class="form-control bg-light" value="MJS-00019" readonly></td>
                    <td><input type="text" class="form-control bg-light" value="Burma Ruby Oval" readonly></td>
                    <td><input type="text" class="form-control bg-light fw-bold" value="Ruby" readonly></td>
                    <td><input type="text" class="form-control bg-light" value="Oval" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="text" class="form-control" value="—" readonly></td>
                    <td><input type="text" class="form-control bg-light" value="AAA (Burma)" readonly></td>
                    <td><input type="text" class="form-control bg-light text-primary fw-bold" value="GRS-2026-4471" readonly></td>
                    <td><input type="number" class="form-control" value="6"></td>
                    <td><input type="number" step="any" class="form-control" value="7.53"></td>
                    <td><input type="text" class="form-control bg-light" value="6x4mm" readonly></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="10800" readonly title="Pulled from this item's known purchase cost"></td>
                    <td><input type="number" step="any" class="form-control bg-light" value="81324.00" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                  </tr>
                </tbody>
              </table>
              <div class="alert alert-light border" style="font-size:.85rem;">
                <i class="fas fa-info-circle text-primary"></i>
                Rows are added by scanning/searching an item above (Phase 2 will wire this up for real). Qty and Weight/Size typed here can never exceed what's actually available in stock for that item — the system already knows, because it's the same stock Purchase brought in.
              </div>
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
            On a real save: this inventory's status changes from <strong>"In Stock"</strong> to <strong>"In Production (WIP)"</strong> against this Order No. and this Karigar — raw inventory quantity/weight goes down by exactly what's issued here. Nothing is consumed or costed as a finished item yet; that happens on the <em>Receive from Production</em> screen, once the karigar delivers the finished good back — at that point the finished good's cost = raw material actually consumed (from here) + CM/making cost.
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

  // ===================================================================
  // MOCKUP ONLY — demonstrates the "select from inventory" interaction
  // (fixes #5 & #7). Phase 2 replaces this in-memory list with a real
  // AJAX call to the raw-inventory endpoint, exactly like Sale Invoice's
  // barcode/name search does today.
  // ===================================================================
  const MOCK_RAW_INVENTORY = @json($inventoryItems);

  function searchRawInventory(term) {
    const box = $('#raw_name_search_results');
    term = (term || '').trim().toLowerCase();
    if (!term) { box.hide().empty(); return; }

    const matches = MOCK_RAW_INVENTORY.filter(i => i.name.toLowerCase().includes(term));
    if (!matches.length) {
      box.html('<div class="p-2 text-muted small">No matching raw inventory item.</div>').show();
      return;
    }
    box.empty();
    matches.forEach(item => {
      const cert = item.certificate_no ? `<span class="text-primary fw-bold">Cert: ${item.certificate_no}</span>` : '<span class="text-muted">No certificate</span>';
      box.append(`
        <div class="p-2 border-bottom" style="cursor:pointer;" onclick='alert("Wireframe only — selecting ${item.barcode} becomes real in Phase 2. It would add a Raw Material row exactly like the sample rows above, including its certificate no. where it has one.")'>
          <div class="d-flex justify-content-between">
            <strong>${item.name}</strong>
            <span class="text-muted small">${item.barcode}</span>
          </div>
          <div class="small text-muted">${item.type} · Available: ${item.available_weight} ${item.type === 'Gold' ? 'g' : 'ct'} (${item.available_qty} pcs) · Rate: ${item.rate}</div>
          <div class="small">${cert}</div>
        </div>
      `);
    });
    box.show();
  }

  function scanRawBarcode() {
    const code = $('#raw_barcode_scan_input').val().trim();
    const result = $('#raw_scan_result');
    if (!code) return;
    const item = MOCK_RAW_INVENTORY.find(i => i.barcode.toLowerCase() === code.toLowerCase());
    if (!item) {
      result.removeClass('d-none alert-success').addClass('alert-danger').text('No raw inventory item with that barcode.');
      return;
    }
    const certLine = item.certificate_no ? ` — Certificate No. ${item.certificate_no}` : ' — no certificate on this item';
    result.removeClass('d-none alert-danger').addClass('alert-success').text(`Found: ${item.name}${certLine}. (Wireframe only — adding the row becomes real in Phase 2.)`);
  }

  $('#raw_barcode_scan_input').on('keydown', function (e) {
    if (e.key === 'Enter') { e.preventDefault(); scanRawBarcode(); }
  });
</script>
@endsection
