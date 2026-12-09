<aside id="sidebar-left" class="sidebar-left">
  <div class="sidebar-header">
    <div class="sidebar-title" style="display: flex; justify-content: space-between;">
      <a href="{{ route('dashboard') }}" class="logo">
        <img src="/assets/img/billtrix-logo-1.png" class="sidebar-logo" alt="BillTrix Logo" />
      </a>
      <div class="d-md-none toggle-sidebar-left col-1"
           data-toggle-class="sidebar-left-opened"
           data-target="html"
           data-fire-event="sidebar-left-opened">
        <i class="fas fa-times" aria-label="Toggle sidebar"></i>
      </div>
    </div>
    <div class="sidebar-toggle d-none d-md-block"
         data-toggle-class="sidebar-left-collapsed"
         data-target="html"
         data-fire-event="sidebar-left-toggle">
      <i class="fas fa-bars" aria-label="Toggle sidebar"></i>
    </div>
  </div>

  <div class="nano">
    <div class="nano-content">
      <nav id="menu" class="nav-main" role="navigation">
        <ul class="nav nav-main">

          {{-- Dashboard --}}
          <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard') }}">
              <i class="fa fa-home" aria-hidden="true"></i>
              <span>Dashboard</span>
            </a>
          </li>

          {{-- User Management --}}
          @if(auth()->user()->can('user_roles.index') || auth()->user()->can('users.index'))
          <li class="nav-parent {{ request()->routeIs('roles.*') || request()->routeIs('users.*') ? 'nav-expanded nav-active' : '' }}">
            <a class="nav-link" href="#">
              <i class="fa fa-user-shield"></i>
              <span>Users</span>
            </a>
            <ul class="nav nav-children">
              @can('user_roles.index')
                <li class="{{ request()->routeIs('roles.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('roles.index') }}">Roles &amp; Permissions</a>
                </li>
              @endcan
              @can('users.index')
                <li class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('users.index') }}">All Users</a>
                </li>
              @endcan
            </ul>
          </li>
          @endif

          {{-- Accounts --}}
          @if(auth()->user()->can('coa.index') || auth()->user()->can('shoa.index'))
          <li class="nav-parent {{ request()->routeIs('coa.*') || request()->routeIs('shoa.*') ? 'nav-expanded nav-active' : '' }}">
            <a class="nav-link" href="#">
              <i class="fa fa-book"></i>
              <span>Accounts</span>
            </a>
            <ul class="nav nav-children">
              @can('coa.index')
                <li class="{{ request()->routeIs('coa.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('coa.index') }}">Chart of Accounts</a>
                </li>
              @endcan
              @can('shoa.index')
                <li class="{{ request()->routeIs('shoa.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('shoa.index') }}">Sub Heads</a>
                </li>
              @endcan
            </ul>
          </li>
          @endif

          {{-- Products --}}
          @if(
            auth()->user()->can('product_categories.index') ||
            auth()->user()->can('product_subcategories.index') ||
            auth()->user()->can('attributes.index') ||
            auth()->user()->can('products.index')
          )
          <li class="nav-parent {{
            request()->routeIs('product_categories.*') ||
            request()->routeIs('product_subcategories.*') ||
            request()->routeIs('attributes.*') ||
            request()->routeIs('products.*')
              ? 'nav-expanded nav-active' : ''
          }}">
            <a class="nav-link" href="#">
              <i class="fa fa-layer-group"></i>
              <span>Products</span>
            </a>
            <ul class="nav nav-children">
              @can('product_categories.index')
                <li class="{{ request()->routeIs('product_categories.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('product_categories.index') }}">Categories</a>
                </li>
              @endcan
              @can('product_subcategories.index')
                <li class="{{ request()->routeIs('product_subcategories.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('product_subcategories.index') }}">Sub Categories</a>
                </li>
              @endcan
              @can('attributes.index')
                <li class="{{ request()->routeIs('attributes.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('attributes.index') }}">Attributes</a>
                </li>
              @endcan
              @can('products.index')
                <li class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('products.index') }}">All Products</a>
                </li>
              @endcan
            </ul>
          </li>
          @endif

          {{-- Purchase --}}
          {{-- FIX (Selling Price nav): also show this parent menu for a user
               who only has purchase_invoices.edit (e.g. someone granted just
               enough access to update Selling Price) so that link below
               isn't hidden behind the Invoices-list permission. --}}
          {{-- OFFLINE MODE: Purchasing creates new barcoded stock, which risks
               an unreconcilable duplicate barcode if the client also receives
               stock on the live site before syncing — so this whole menu is
               hidden on an offline build (config/app.php "offline_mode").
               The routes are also blocked server-side (see
               App\Http\Middleware\BlockOfflineRestrictedModules), so this is
               purely so the client doesn't see a dead link, not the only
               safeguard. --}}
          @if(!config('app.offline_mode') && (auth()->user()->can('purchase_invoices.index') || auth()->user()->can('purchase_invoices.edit') || auth()->user()->can('purchase_return.index')))
          <li class="nav-parent {{ request()->routeIs('purchase_invoices.*') || request()->routeIs('purchase_return.*') || request()->routeIs('selling_price.*') ? 'nav-expanded nav-active' : '' }}">
            <a class="nav-link" href="#">
              <i class="fa fa-shopping-cart"></i>
              <span>Purchase</span>
            </a>
            <ul class="nav nav-children">
              @can('purchase_invoices.index')
                <li class="{{ request()->routeIs('purchase_invoices.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('purchase_invoices.index') }}">Invoices</a>
                </li>
              @endcan
              {{-- FEATURE (bulk Selling Price update): its own standalone
                   screen — see SellingPriceController and routes/web.php
                   ('selling_price.index'). Reuses the existing
                   'purchase_invoices.edit' permission, no new permission
                   module introduced for this. --}}
              @can('purchase_invoices.edit')
                <li class="{{ request()->routeIs('selling_price.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('selling_price.index') }}">Selling Price</a>
                </li>
              @endcan
              @can('purchase_return.index')
                <li class="{{ request()->routeIs('purchase_return.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('purchase_return.index') }}">Returns</a>
                </li>
              @endcan
            </ul>
          </li>
          @endif

          {{-- Sale --}}
          {{-- FIX (POS nav): also show this parent menu for a user who only has
               pos.index (e.g. counter staff without Invoices-list access), so
               the POS link below isn't hidden behind the Invoices-list permission. --}}
          @if(auth()->user()->can('sale_invoices.index') || auth()->user()->can('pos.index') || auth()->user()->can('sale_return.index') || auth()->user()->can('quotations.index'))
          <li class="nav-parent {{ request()->routeIs('sale_invoices.*') || request()->routeIs('sale_return.*') || request()->routeIs('quotations.*') ? 'nav-expanded nav-active' : '' }}">
            <a class="nav-link" href="#">
              <i class="fa fa-cash-register"></i>
              <span>Sale</span>
            </a>
            <ul class="nav nav-children">
              @can('sale_invoices.index')
                <li class="{{ request()->routeIs('sale_invoices.*') && !request()->routeIs('sale_invoices.pos*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('sale_invoices.index') }}">Invoices</a>
                </li>
              @endcan
              {{-- Quotation: record-only document, no ledger / inventory impact. --}}
              @can('quotations.index')
                <li class="{{ request()->routeIs('quotations.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('quotations.index') }}">Quotations</a>
                </li>
              @endcan
              {{-- POS: its own module/permission ('pos.index') — see routes/web.php. --}}
              @can('pos.index')
                <li class="{{ request()->routeIs('sale_invoices.pos*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('sale_invoices.pos') }}">POS</a>
                </li>
              @endcan
              @can('sale_return.index')
                <li class="{{ request()->routeIs('sale_return.*') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('sale_return.index') }}">Return</a>
                </li>
              @endcan
            </ul>
          </li>
          @endif

          {{-- Vouchers --}}
          @can('vouchers.index')
          <li class="{{ request()->routeIs('vouchers.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('vouchers.index', 'purchase') }}">
              <i class="fa fa-money-check"></i>
              <span>Vouchers</span>
            </a>
          </li>
          @endcan

          {{-- Consignments --}}
          @can('consignments.index')
          <li class="{{ request()->routeIs('consignments.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('consignments.index') }}">
              <i class="fas fa-handshake"></i>
              <span>Consignments</span>
            </a>
          </li>
          @endcan

          {{-- Production — PHASE 1 wireframe/mockup only (see
               ProductionMockupController's doc-comment). No permission gate
               yet since there's no real module/table behind it; remove this
               block once Phase 2+ wires up a real permission. --}}
          <li class="nav-parent {{ request()->routeIs('production.*') ? 'nav-expanded nav-active' : '' }}">
            <a class="nav-link" href="#">
              <i class="fas fa-industry"></i>
              <span>Production <small class="text-muted">(Preview)</small></span>
            </a>
            <ul class="nav nav-children">
              <li class="{{ request()->routeIs('production.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('production.index') }}">All Orders</a>
              </li>
              <li class="{{ request()->routeIs('production.create') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('production.create') }}">Issue to Production</a>
              </li>
              <li class="{{ request()->routeIs('production.receive') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('production.receive') }}">Receive From Production</a>
              </li>
            </ul>
          </li>

          {{-- Reports --}}
          @if(
            auth()->user()->can('reports.inventory') ||
            auth()->user()->can('reports.purchase')  ||
            auth()->user()->can('reports.sales')     ||
            auth()->user()->can('reports.accounts')
          )
          <li class="nav-parent {{ request()->routeIs('reports.*') ? 'nav-expanded nav-active' : '' }}">
            <a class="nav-link" href="#">
              <i class="fa fa-chart-bar"></i>
              <span>Reports</span>
            </a>
            <ul class="nav nav-children">
              @can('reports.inventory')
                <li class="{{ request()->routeIs('reports.inventory') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('reports.inventory') }}">Inventory</a>
                </li>
              @endcan
              @can('reports.purchase')
                <li class="{{ request()->routeIs('reports.purchase') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('reports.purchase') }}">Purchase</a>
                </li>
              @endcan
              @can('reports.sales')
                <li class="{{ request()->routeIs('reports.sale') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('reports.sale') }}">Sales</a>
                </li>
              @endcan
              <li class="{{ request()->routeIs('reports.profit_gold_rate') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('reports.profit_gold_rate') }}">Sale Profit - Gold Rate</a>
              </li>
              <li class="{{ request()->routeIs('reports.profit_item_price') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('reports.profit_item_price') }}">Sale Profit - Item Price</a>
              </li>
              @can('reports.accounts')
                <li class="{{ request()->routeIs('reports.accounts') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('reports.accounts') }}">Accounts</a>
                </li>
              @endcan
            </ul>
          </li>
          @endif

          {{-- Offline/Live Sync — super-admin only (handles raw ledger data
               directly, not a normal permission-gated module). On an offline
               build this is "Export for Sync"; on the live site, once built,
               it'll be "Import Offline Data" instead — same page. --}}
          @if(auth()->user()->id === 1 || auth()->user()->hasRole('super-admin'))
          <li class="{{ request()->routeIs('sync.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('sync.index') }}">
              <i class="fa fa-sync"></i>
              <span>Sync</span>
            </a>
          </li>
          @endif

        </ul>
      </nav>
    </div>

    <script>
      if (typeof localStorage !== 'undefined') {
        if (localStorage.getItem('sidebar-left-position') !== null) {
          var sidebarLeft = document.querySelector('#sidebar-left .nano-content');
          sidebarLeft.scrollTop = localStorage.getItem('sidebar-left-position');
        }
      }
    </script>
  </div>
</aside>