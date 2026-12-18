<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * PHASE 1 — WIREFRAME / MOCKUP ONLY.
 *
 * This is the Production module's Phase-1 deliverable: a visual pitch of
 * the screens, using the exact same layout/components the rest of the
 * software already uses, so the client can review the FIELDS and FLOW
 * before any real work starts.
 *
 * Nothing here is real yet:
 *  - No database table/model for Production Orders exists.
 *  - Every dropdown below (karigars, stone categories, etc.) is dummy
 *    sample data, not pulled from the database.
 *  - There is no store()/update() — the "Save" buttons on these screens
 *    do nothing (by design, this is Phase 1).
 *
 * Planned phases (per client discussion):
 *   1. Wireframe/mockup (this)              — field layout only, for sign-off
 *   2. Front-end only                       — real entry + live calculations,
 *                                              no submit/backend
 *   3. CRUD                                 — real save, no accounting impact
 *   4. Full accounting integration          — inventory/WIP/payables/ledgers
 *
 * This controller (and its two routes/views) should be deleted or replaced
 * once Phase 2 starts.
 */
class ProductionMockupController extends Controller
{
    /** Screen 0 — list of all Production Orders, at whatever stage each is in. */
    public function index(Request $request)
    {
        return view('production.index', [
            'orders' => $this->dummyOrdersFull(),
        ]);
    }

    /** Screen 1 — Issue raw material to a karigar/CMT for production. */
    public function create(Request $request)
    {
        return view('production.create', [
            'karigars'        => $this->dummyKarigars(),
            'stoneCategories' => $this->dummyStoneCategories(),
            'itemCategories'  => $this->dummyItemCategories(),
            'inventoryItems'  => $this->dummyInventoryItems(),
        ]);
    }

    /** Screen 1b — View a single order: shows it wherever it currently is in the flow. */
    public function show(Request $request, $id)
    {
        $orders = collect($this->dummyOrdersFull());
        $order  = $orders->firstWhere('id', (int) $id) ?? $orders->first();

        return view('production.show', ['order' => $order]);
    }

    /** Screen 2 — Receive finished goods back from the karigar/CMT. */
    public function receive(Request $request)
    {
        return view('production.receive', [
            'productionOrders' => $this->dummyProductionOrders(),
            'categories'       => $this->dummyItemCategories(),
            // NEW (fix #4): next Production item code, "PO-" + sequence —
            // its own series, separate from Purchase's own item-code
            // sequence, so a finished good coming out of Production can
            // never end up sharing a code with a purchased item.
            'nextItemCode'     => 'PO-00002',
        ]);
    }

    // Two sample orders, each at a DIFFERENT stage of the flow, so the list
    // + show screens can demonstrate the full lifecycle: Issued (raw material
    // out, nothing back yet) and Completed (finished good received, costed,
    // and posted — the end state).
    private function dummyOrdersFull(): array
    {
        return [
            [
                'id'        => 1,
                'order_no'  => 'PRO-00001',
                'order_date'=> '2026-12-01',
                'karigar'   => 'Rashid Karigar Works',
                'order_type'=> 'New Manufacturing',
                // NEW (fix #1): what are we actually ordering — article/jewelry
                // type + design details, visible from the moment it's issued,
                // not only once the finished good comes back.
                'item_category' => 'Ring',
                'design_code'   => 'DC-1042',
                'design_details'=> 'Solitaire ring, round brilliant centre diamond (VS1/F), oval Burma ruby side stones, 22K gold mount.',
                'expected_date' => '2026-12-10',
                'status'    => 'Completed',
                // NEW: every raw material line is now sourced FROM INVENTORY
                // (fix #5) — item_code is the real inventory barcode, and
                // purity / clarity / quality / size are separate columns
                // (fixes #2, #3) instead of one combined "spec" column.
                'raw_material' => [
                    ['type' => 'Gold',    'item_code' => 'MJ-00412',  'desc' => '22K raw gold for ring', 'category' => '—',    'shape' => '—',     'purity' => '22K (0.9167)', 'clarity' => '—',   'quality' => '—',        'certificate_no' => null,              'qty' => 1, 'weight' => 12.500, 'size' => '—',        'rate' => 225.50, 'value' => 2581.57],
                    ['type' => 'Diamond', 'item_code' => 'MJD-00087', 'desc' => 'Centre stone',          'category' => '—',    'shape' => 'Round', 'purity' => '—',            'clarity' => 'VS1', 'quality' => 'F Color',  'certificate_no' => 'GIA 2235577104',  'qty' => 1, 'weight' => 0.45,   'size' => '4.9mm',    'rate' => 1800,   'value' => 810.00],
                    ['type' => 'Stone',   'item_code' => 'MJS-00019', 'desc' => 'Side stones',           'category' => 'Ruby', 'shape' => 'Oval',  'purity' => '—',            'clarity' => '—',   'quality' => 'AAA (Burma)', 'certificate_no' => 'GRS-2026-4471', 'qty' => 6, 'weight' => 7.53,   'size' => '6x4mm',    'rate' => 10800,  'value' => 81324.00],
                ],
                'consumption' => [
                    ['material' => 'Gold (g)',      'issued' => 12.500, 'consumed' => 12.100, 'wastage' => 0.400, 'wastage_value' => 90.20],
                    ['material' => 'Diamond (ct)',  'issued' => 0.450,  'consumed' => 0.450,  'wastage' => 0.000, 'wastage_value' => 0.00],
                    ['material' => 'Stone - Ruby (ct)', 'issued' => 7.530, 'consumed' => 7.300, 'wastage' => 0.230, 'wastage_value' => 2484.00],
                ],
                // NEW: finished item now gets its OWN code (fix #4) — "PO-"
                // + sequence, a completely separate numbering series from
                // Purchase's item codes (e.g. "MJ-00412" above), so the two
                // can never collide.
                'finished_goods' => [
                    ['item_code' => 'PO-00001', 'item' => 'Ruby Ring - RR1042', 'category' => 'Ring', 'design_code' => 'DC-1042', 'design_details' => 'Solitaire ring, round brilliant centre diamond (VS1/F), oval Burma ruby side stones, 22K gold mount.', 'gross_wt' => 4.800, 'purity' => '22K (0.9167)', 'purity_wt' => 4.400, 'qty' => 1, 'raw_value' => 83015.57, 'cm_rate' => 500, 'cm_value' => 500.00, 'item_cost' => 83515.57],
                ],
                'totals' => ['raw_consumed' => 83015.57, 'wastage_value' => 2574.20, 'cm_cost' => 500.00, 'finished_cost' => 83515.57],
            ],
            [
                'id'        => 2,
                'order_no'  => 'PRO-00002',
                'order_date'=> '2026-12-05',
                'karigar'   => 'Al Noor CMT',
                'order_type'=> 'New Manufacturing',
                'item_category' => 'Bracelet',
                'design_code'   => 'DC-1077',
                'design_details'=> 'Tennis-style bracelet, bezel-set round emerald accents.',
                'expected_date' => '2026-12-15',
                'status'    => 'Issued - Pending Production',
                'raw_material' => [
                    ['type' => 'Gold',  'item_code' => 'MJ-00415',  'desc' => '21K raw gold for bracelet', 'category' => '—',       'shape' => '—',     'purity' => '21K (0.875)', 'clarity' => '—', 'quality' => '—',  'certificate_no' => null, 'qty' => 1, 'weight' => 18.200, 'size' => '—',     'rate' => 215.00, 'value' => 3913.00],
                    ['type' => 'Stone', 'item_code' => 'MJS-00032', 'desc' => 'Accent stones',             'category' => 'Emerald', 'shape' => 'Round', 'purity' => '—',           'clarity' => '—', 'quality' => 'AA', 'certificate_no' => null, 'qty' => 6, 'weight' => 2.10,   'size' => '2.5mm', 'rate' => 4200,   'value' => 8820.00],
                ],
                'consumption'    => [],
                'finished_goods' => [],
                'totals'         => null,
            ],
            // NEW (fix #6): built directly from the client's own "A. HAMEED"
            // supply-note example (Zerra Jewellery Trading LLC / Abdul Hameed
            // Bhai) — same manufacturer, same 995-gold-given + multi-size
            // round/baguette diamond rows, same style the client will
            // actually recognise from their own paperwork. Shown here still
            // "Issued" (raw material out, nothing back yet), the same stage
            // their real SM-00001 note describes.
            [
                'id'        => 3,
                'order_no'  => 'PRO-00003',
                'order_date'=> '2026-12-08',
                'karigar'   => 'Zerra Jewellery Trading LLC (Abdul Hameed Bhai)',
                'order_type'=> 'New Manufacturing',
                'item_category' => 'Bracelet + Earing Set',
                'design_code'   => 'SM-00001',
                'design_details'=> '995 fine gold given: 54.62 gms (≈72.47 gms approx finished weight). Round + baguette diamonds per attached supply note, multiple sizes (1.9mm–3.5mm).',
                'expected_date' => '2026-12-20',
                'status'    => 'Issued - Pending Production',
                'raw_material' => [
                    ['type' => 'Gold',    'item_code' => 'MJ-00310',  'desc' => '995 Fine Gold (given for Bracelet + Earrings)', 'category' => '—', 'shape' => '—',        'purity' => '995 (0.995)', 'clarity' => '—',       'quality' => '—', 'certificate_no' => null,             'qty' => 1,  'weight' => 54.620, 'size' => '—',          'rate' => 228.75, 'value' => 12494.87],
                    ['type' => 'Diamond', 'item_code' => 'MJD-00301', 'desc' => 'Round Diamond',                                 'category' => '—', 'shape' => 'Round',    'purity' => '—',           'clarity' => 'VS1',     'quality' => '—', 'certificate_no' => 'GIA 7701122345', 'qty' => 30, 'weight' => 0.78,   'size' => '1.9mm',      'rate' => 1500,   'value' => 1170.00],
                    ['type' => 'Diamond', 'item_code' => 'MJD-00302', 'desc' => 'Round Diamond',                                 'category' => '—', 'shape' => 'Round',    'purity' => '—',           'clarity' => 'VS1',     'quality' => '—', 'certificate_no' => null,             'qty' => 50, 'weight' => 1.91,   'size' => '2.2mm',      'rate' => 1500,   'value' => 2865.00],
                    ['type' => 'Diamond', 'item_code' => 'MJD-00303', 'desc' => 'Baguette Diamond',                              'category' => '—', 'shape' => 'Baguette', 'purity' => '—',           'clarity' => 'VVS-VS',  'quality' => '—', 'certificate_no' => null,             'qty' => 60, 'weight' => 3.53,   'size' => '3.5x1.6mm',  'rate' => 1650,   'value' => 5824.50],
                ],
                'consumption'    => [],
                'finished_goods' => [],
                'totals'         => null,
            ],
        ];
    }

    // NEW (fixes #5 & #7): Raw inventory items available to "Issue to
    // Production" — this is what the new Scan/Search bar on the create
    // screen searches, so raw material always comes FROM existing stock
    // (and that stock would really go down on a real save) instead of being
    // freely typed in. "rate" here is the item's own purchase cost, already
    // known from the Purchase module, so Raw Material Value — and therefore
    // the finished good's eventual cost — never has to be guessed or
    // retyped. Items that were purchased with a certificate (as Purchase
    // Invoice already supports) carry that certificate_no through here too,
    // so it shows the moment the item is selected.
    private function dummyInventoryItems(): array
    {
        return [
            ['barcode' => 'MJ-00412',  'name' => '22K Gold Bar',               'type' => 'Gold',    'category' => '—',       'shape' => '—',        'purity' => '22K (0.9167)', 'clarity' => '—',      'quality' => '—',       'certificate_no' => null,             'size' => '—',         'available_qty' => 1,  'available_weight' => 145.200, 'rate' => 225.50],
            ['barcode' => 'MJ-00415',  'name' => '21K Gold Bar',               'type' => 'Gold',    'category' => '—',       'shape' => '—',        'purity' => '21K (0.875)',  'clarity' => '—',      'quality' => '—',       'certificate_no' => null,             'size' => '—',         'available_qty' => 1,  'available_weight' => 96.400,  'rate' => 215.00],
            ['barcode' => 'MJ-00310',  'name' => '995 Fine Gold Bar',          'type' => 'Gold',    'category' => '—',       'shape' => '—',        'purity' => '995 (0.995)',  'clarity' => '—',      'quality' => '—',       'certificate_no' => null,             'size' => '—',         'available_qty' => 1,  'available_weight' => 210.000, 'rate' => 228.75],
            ['barcode' => 'MJD-00087', 'name' => 'Round Diamond 0.45ct',      'type' => 'Diamond', 'category' => '—',       'shape' => 'Round',    'purity' => '—',            'clarity' => 'VS1',    'quality' => 'F Color', 'certificate_no' => 'GIA 2235577104', 'size' => '4.9mm',     'available_qty' => 6,  'available_weight' => 2.70,    'rate' => 1800],
            ['barcode' => 'MJD-00301', 'name' => 'Round Diamond 0.78ct',      'type' => 'Diamond', 'category' => '—',       'shape' => 'Round',    'purity' => '—',            'clarity' => 'VS1',    'quality' => '—',       'certificate_no' => 'GIA 7701122345', 'size' => '1.9mm',     'available_qty' => 30, 'available_weight' => 23.40,   'rate' => 1500],
            ['barcode' => 'MJD-00303', 'name' => 'Baguette Diamond 3.53ct',   'type' => 'Diamond', 'category' => '—',       'shape' => 'Baguette', 'purity' => '—',            'clarity' => 'VVS-VS', 'quality' => '—',       'certificate_no' => null,             'size' => '3.5x1.6mm', 'available_qty' => 60, 'available_weight' => 3.53,    'rate' => 1650],
            ['barcode' => 'MJS-00019', 'name' => 'Burma Ruby Oval',           'type' => 'Stone',   'category' => 'Ruby',    'shape' => 'Oval',     'purity' => '—',            'clarity' => '—',      'quality' => 'AAA (Burma)', 'certificate_no' => 'GRS-2026-4471', 'size' => '6x4mm',  'available_qty' => 12, 'available_weight' => 18.40,   'rate' => 10800],
            ['barcode' => 'MJS-00032', 'name' => 'Emerald Round - Accent',    'type' => 'Stone',   'category' => 'Emerald', 'shape' => 'Round',    'purity' => '—',            'clarity' => '—',      'quality' => 'AA',      'certificate_no' => null,             'size' => '2.5mm',     'available_qty' => 40, 'available_weight' => 12.00,   'rate' => 4200],
        ];
    }

    private function dummyKarigars(): array
    {
        return [
            ['id' => 1, 'name' => 'Rashid Karigar Works'],
            ['id' => 2, 'name' => 'Al Noor CMT'],
            ['id' => 3, 'name' => 'Imran Goldsmith'],
        ];
    }

    // NEW requirement: stones need their own category — currently (in
    // Purchase/Sale) a stone is just a name typed on the item's "parts" row,
    // with no category of its own.
    private function dummyStoneCategories(): array
    {
        return [
            ['id' => 1, 'name' => 'Ruby'],
            ['id' => 2, 'name' => 'Emerald'],
            ['id' => 3, 'name' => 'Sapphire'],
            ['id' => 4, 'name' => 'Cubic Zirconia'],
            ['id' => 5, 'name' => 'Other'],
        ];
    }

    private function dummyProductionOrders(): array
    {
        return [
            ['id' => 1, 'order_no' => 'PRO-00001', 'karigar' => 'Rashid Karigar Works', 'date' => '2026-12-01'],
            ['id' => 2, 'order_no' => 'PRO-00002', 'karigar' => 'Al Noor CMT',          'date' => '2026-12-05'],
        ];
    }

    // FIX (client feedback): "Jewelry Type / Article" must come from the
    // real Product Categories table — the exact same one Purchase already
    // uses (ProductCategory::orderBy('name')->get()) — not a separate,
    // invented list. These 10 rows are copied verbatim from
    // database/seeders/DatabaseSeeder.php (including the existing spelling
    // of "Earing"/"Pendent"/"Bangel" — kept as-is to match the real data,
    // not "corrected", since Phase 3 will read straight from that table).
    private function dummyItemCategories(): array
    {
        return [
            ['id' =>  1, 'name' => 'Diamond',  'code' => 'DIAM'],
            ['id' =>  2, 'name' => 'Gold',     'code' => 'GOLD'],
            ['id' =>  3, 'name' => 'Stone',    'code' => 'STON'],
            ['id' =>  4, 'name' => 'Chain',    'code' => 'CHAI'],
            ['id' =>  5, 'name' => 'Ring',     'code' => 'RING'],
            ['id' =>  6, 'name' => 'Earing',   'code' => 'EARI'],
            ['id' =>  7, 'name' => 'Pendent',  'code' => 'PEND'],
            ['id' =>  8, 'name' => 'Bracelet', 'code' => 'BRAC'],
            ['id' =>  9, 'name' => 'Bangel',   'code' => 'BANG'],
            ['id' => 10, 'name' => 'Necklace', 'code' => 'NECK'],
        ];
    }
}
