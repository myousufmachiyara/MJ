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
                'design_code' => 'DC-1042',
                'expected_date' => '2026-12-10',
                'status'    => 'Completed',
                'raw_material' => [
                    ['type' => 'Gold',    'desc' => '22K raw gold for ring', 'category' => '—',    'shape' => '—',    'spec' => '22K (0.9167)', 'qty' => 1, 'weight' => 12.500, 'rate' => 225.50, 'value' => 2581.57],
                    ['type' => 'Diamond', 'desc' => 'Centre stone',          'category' => '—',    'shape' => 'Round','spec' => 'VS1 / F',      'qty' => 1, 'weight' => 0.45,   'rate' => 1800,   'value' => 810.00],
                    ['type' => 'Stone',   'desc' => 'Side stones',           'category' => 'Ruby', 'shape' => 'Oval', 'spec' => '—',            'qty' => 1, 'weight' => 7.53,   'rate' => 10800,  'value' => 81324.00],
                ],
                'consumption' => [
                    ['material' => 'Gold (g)',      'issued' => 12.500, 'consumed' => 12.100, 'wastage' => 0.400, 'wastage_value' => 90.20],
                    ['material' => 'Diamond (ct)',  'issued' => 0.450,  'consumed' => 0.450,  'wastage' => 0.000, 'wastage_value' => 0.00],
                    ['material' => 'Stone - Ruby (ct)', 'issued' => 7.530, 'consumed' => 7.300, 'wastage' => 0.230, 'wastage_value' => 2484.00],
                ],
                'finished_goods' => [
                    ['item' => 'Ruby Ring - RR1042', 'category' => 'Ring', 'design_code' => 'DC-1042', 'gross_wt' => 4.800, 'purity' => '22K (0.9167)', 'purity_wt' => 4.400, 'qty' => 1, 'raw_value' => 83015.57, 'cm_rate' => 500, 'cm_value' => 500.00, 'item_cost' => 83515.57],
                ],
                'totals' => ['raw_consumed' => 83015.57, 'wastage_value' => 2574.20, 'cm_cost' => 500.00, 'finished_cost' => 83515.57],
            ],
            [
                'id'        => 2,
                'order_no'  => 'PRO-00002',
                'order_date'=> '2026-12-05',
                'karigar'   => 'Al Noor CMT',
                'order_type'=> 'New Manufacturing',
                'design_code' => 'DC-1077',
                'expected_date' => '2026-12-15',
                'status'    => 'Issued - Pending Production',
                'raw_material' => [
                    ['type' => 'Gold',  'desc' => '21K raw gold for bracelet', 'category' => '—', 'shape' => '—', 'spec' => '21K (0.875)', 'qty' => 1, 'weight' => 18.200, 'rate' => 215.00, 'value' => 3913.00],
                    ['type' => 'Stone', 'desc' => 'Accent stones', 'category' => 'Emerald', 'shape' => 'Round', 'spec' => '—', 'qty' => 6, 'weight' => 2.10, 'rate' => 4200, 'value' => 8820.00],
                ],
                'consumption'    => [],
                'finished_goods' => [],
                'totals'         => null,
            ],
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

    private function dummyItemCategories(): array
    {
        return [
            ['id' => 1, 'name' => 'Ring'],
            ['id' => 2, 'name' => 'Bracelet'],
            ['id' => 3, 'name' => 'Earrings'],
            ['id' => 4, 'name' => 'Necklace'],
        ];
    }
}

