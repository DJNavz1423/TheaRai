<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  {{-- css links --}}
  <link rel="icon" href="{{ asset('img/logos/TheaRaiLogo_Secondary.ico') }}" type="image/x-icon">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/loader.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/cashier/sidebar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/cashier/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pos/qrNotifBadge.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pos/inventoryNotif.css') }}">
  <style>
    .modal{
      height: auto !important;
      z-index: 9999 !important;
    }
  </style>

  @stack('styles')

  <title>TheaRai Eatery | @yield('title', 'POS')</title>
</head>

<body>
  @include('partials.loader')

  <aside id="sidebar">
    <nav>
      <ul>
        {{-- logo --}}
        <li>
          <span class="logo d-flex">
            <img src="{{ asset('img/logos/TheaRaiLogo_Secondary.webp') }}" alt="TheaRai Logo">
          </span>

          <button onclick=toggleSidebar() id="toggle-btn" class="sidebar-btn">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z"/></svg>
          </button>
        </li>

        {{-- Navigation tabs --}}

        <li class="{{ request()->routeIs('cashier.dashboard') ? 'active' : '' }}">
          <a href="{{ route('cashier.dashboard') }}">
          <span class="icon-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px" fill="#e3e3e3"><path d="M17,20q-0.43,0-0.71-0.29Q16,19.43 16,19V14q0-0.43 0.29-0.71T17,13h2q0.43,0 0.71,0.29T20,14v5q0,0.43-0.29,0.71T19,20H17Zm-6,0q-0.42,0-0.71-0.29Q10,19.43 10,19V5q0-0.43 0.29-0.71T11,4h2q0.43,0 0.71,0.29T14,5V19q0,0.43-0.29,0.71T13,20H11ZM5,20q-0.42,0-0.71-0.29Q4,19.43 4,19V10Q4,9.57 4.29,9.29T5,9H7Q7.43,9 7.71,9.29T8,10v9q0,0.43-0.29,0.71T7,20H5Z"/></svg>
          </span>
          <span class="nav-item">Dashboard</span>
          </a>
        </li>

        <li class="{{ request()->routeIs('cashier.pos') ? 'active' : '' }}">
          <a href="{{ url('/cashier/pos') }}">
          <span class="icon-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Zm80-360h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240ZM360-280Z"/></svg>
          </span>
          <span class="nav-item">P.O.S</span>
          </a>
        </li>

        <li class="{{ request()->routeIs('cashier.qr.*') ? 'active' : '' }}">
          <a href="{{ url('/cashier/qr-orders') }}">
          <span class="icon-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M160-240v-436L98-810q-7-15-1-30.5t21-22.5q15-7 30.5-1.5T171-844l77 166h464l77-166q7-15 22.5-21t30.5 2q15 7 21 22.5t-1 30.5l-62 134v436q0 33-23.5 56.5T720-160H240q-33 0-56.5-23.5T160-240Zm240-200h160q17 0 28.5-11.5T600-480q0-17-11.5-28.5T560-520H400q-17 0-28.5 11.5T360-480q0 17 11.5 28.5T400-440ZM240-240h480v-358H240v358Zm0 0v-358 358Z"/></svg>
          </span>
          <span class="nav-item">QR Orders</span>
          </a>

          <span class="qr-notif-badge">0</span>
        </li>

        <li class="{{ request()->routeIs('cashier.transactions.index') ? 'active' : '' }}">
          <a href="{{ url('/cashier/transactions') }}">
          <span class="icon-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M856-390 570-104q-12 12-27 18t-30 6q-15 0-30-6t-27-18L103-457q-11-11-17-25.5T80-513v-287q0-33 23.5-56.5T160-880h287q16 0 31 6.5t26 17.5l352 353q12 12 17.5 27t5.5 30q0 15-5.5 29.5T856-390ZM513-160l286-286-353-354H160v286l353 354ZM260-640q25 0 42.5-17.5T320-700q0-25-17.5-42.5T260-760q-25 0-42.5 17.5T200-700q0 25 17.5 42.5T260-640Zm220 160Z"/></svg>
          </span>
          <span class="nav-item">Sales Transaction</span>
          </a>
        </li>

          {{-- dropdown settings --}}
        <li>
           <button onclick=toggleSubMenu(this) class="dropdown-btn sidebar-btn {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <span class="icon-wrapper">
              <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M433-80q-27 0-46.5-18T363-142l-9-66q-13-5-24.5-12T307-235l-62 26q-25 11-50 2t-39-32l-47-82q-14-23-8-49t27-43l53-40q-1-7-1-13.5v-27q0-6.5 1-13.5l-53-40q-21-17-27-43t8-49l47-82q14-23 39-32t50 2l62 26q11-8 23-15t24-12l9-66q4-26 23.5-44t46.5-18h94q27 0 46.5 18t23.5 44l9 66q13 5 24.5 12t22.5 15l62-26q25-11 50-2t39 32l47 82q14 23 8 49t-27 43l-53 40q1 7 1 13.5v27q0 6.5-2 13.5l53 40q21 17 27 43t-8 49l-48 82q-14 23-39 32t-50-2l-60-26q-11 8-23 15t-24 12l-9 66q-4 26-23.5 44T527-80h-94Zm7-80h79l14-106q31-8 57.5-23.5T639-327l99 41 39-68-86-65q5-14 7-29.5t2-31.5q0-16-2-31.5t-7-29.5l86-65-39-68-99 42q-22-23-48.5-38.5T533-694l-13-106h-79l-14 106q-31 8-57.5 23.5T321-633l-99-41-39 68 86 64q-5 15-7 30t-2 32q0 16 2 31t7 30l-86 65 39 68 99-42q22 23 48.5 38.5T427-266l13 106Zm42-180q58 0 99-41t41-99q0-58-41-99t-99-41q-59 0-99.5 41T342-480q0 58 40.5 99t99.5 41Zm-2-140Z"/></svg>
            </span>

            <span class="nav-item">Settings</span>

            <span class="icon-wrapper dropdown-arrow">
              <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M465-363.5q-7-2.5-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5q-8 0-15-2.5Z"/></svg>
            </span>
          </button>

          <ul class="sub-menu">
            <div>
              <li class="{{ request()->is('/my-account') ? 'active' : '' }}">
                <a href="{{ url('/my-account') }}">My Account</a>
              </li>
            </div>
          </ul>
        </li>
        
        {{-- end of settings --}}

        <li>
          <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button id="logout-btn" class="sidebar-btn">
              <span class="icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h240q17 0 28.5 11.5T480-800q0 17-11.5 28.5T440-760H200v560h240q17 0 28.5 11.5T480-160q0 17-11.5 28.5T440-120H200Zm487-320H400q-17 0-28.5-11.5T360-480q0-17 11.5-28.5T400-520h287l-75-75q-11-11-11-27t11-28q11-12 28-12.5t29 11.5l143 143q12 12 12 28t-12 28L669-309q-12 12-28.5 11.5T612-310q-11-12-10.5-28.5T613-366l74-74Z"/></svg>
              </span>
              <span class="nav-item">Logout</span>
            </button>
          </form>
        </li>
      </ul>
    </nav>
  </aside>

  <main>
    <header id="header" class="border-b">
      <div>
        <button onclick=toggleSidebar() id="header-toggle-btn" class="sidebar-btn hidden-btn" style="position: relative;"> 
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M160-240q-17 0-28.5-11.5T120-280q0-17 11.5-28.5T160-320h640q17 0 28.5 11.5T840-280q0 17-11.5 28.5T800-240H160Zm0-200q-17 0-28.5-11.5T120-480q0-17 11.5-28.5T160-520h640q17 0 28.5 11.5T840-480q0 17-11.5 28.5T800-440H160Zm0-200q-17 0-28.5-11.5T120-680q0-17 11.5-28.5T160-720h640q17 0 28.5 11.5T840-680q0 17-11.5 28.5T800-640H160Z"/></svg>

            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z"/></svg>
          </button>
      </div>
        
        <div class="row">
          <div class="row btn-row">
          <button onclick="window.location.href='{{ url('/cashier/qr-orders') }}'" style="position: relative;">
            <span class="icon-wrapper">
              <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M200-200q-17 0-28.5-11.5T160-240q0-17 11.5-28.5T200-280h40v-280q0-83 50-147.5T420-792v-28q0-25 17.5-42.5T480-880q25 0 42.5 17.5T540-820v28q80 20 130 84.5T720-560v280h40q17 0 28.5 11.5T800-240q0 17-11.5 28.5T760-200H200Zm280-300Zm0 420q-33 0-56.5-23.5T400-160h160q0 33-23.5 56.5T480-80ZM320-280h320v-280q0-66-47-113t-113-47q-66 0-113 47t-47 113v280Z"/></svg>
            </span>
            <span class="qr-notif-badge">0</span>
          </button>

          <!--
          <button>
            <span class="icon-wrapper">
              <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M324-111.5Q251-143 197-197t-85.5-127Q80-397 80-480t31.5-156Q143-709 197-763t127-85.5Q397-880 480-880t156 31.5Q709-817 763-763t85.5 127Q880-563 880-480t-31.5 156Q817-251 763-197t-127 85.5Q563-80 480-80t-156-31.5ZM520-163q119-15 199.5-104.5T800-480q0-123-80.5-212.5T520-797v634Z"/></svg>
            </span>
          </button>-->
        </div>
        
        <div class="row time-row">
          <time id="live-clock"></time>
        </div>
        </div>
    </header>

    <section>
    @yield('content')
    </section>
  </main>

  @include('partials.flash_modal')

  <script type="text/javascript" src="{{ asset('js/dashboard/sidebarToggles.js') }}" defer></script>
  <script type="text/javascript" src="{{ asset('js/utils/liveClock.js') }}" defer></script>

  <script src="{{ asset('js/offline/DB/offlineDB.js') }}" defer></script>
  <script src="{{ asset('js/offline/auth/offlineAuth.js') }}" defer></script>
  <script src="{{ asset('js/offline/auth/password.js') }}" defer></script>
  <script src="{{ asset('js/offline/auth/registerOfflineUser.js') }}" defer></script>
  <script src="{{ asset('js/offline/pos/syncOfflineOrders.js') }}" defer></script>
  @php
    $onlineUser = [
      'id' => auth()->id(),
      'name' => auth()->user()->name,
      'email' => strtolower(auth()->user()->email),
      'role' => auth()->user()->role,
      'branch_id' => auth()->user()->branch_id,
    ];
  @endphp
  <script>
    window.theaRaiOnlineUser = @json($onlineUser);
  </script>
  <script type="text/javascript" src="{{ asset('js/offline/auth/offlineConnectionRedirect.js') }}" defer></script>

  <script>
    (function () {async function sendHeartbeat() {

      /*
      * Do not attempt heartbeat while offline.
      */
      if (!navigator.onLine) {
        return;
      }

      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

      if (!csrfToken) {
          return;
      }

      try {
        const response = await fetch('/heartbeat', {
          method: 'POST', headers: {
            'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json'
            }});

                if (!response.ok) { 
                  console.warn('Heartbeat failed:', response.status);
                }

      } catch (error) {

        /*
        * Network failure is expected when the
        * device is offline. Do not treat it as
        * an application error.
        */

          console.log('Heartbeat skipped: device is offline.');
        }
    }


        /*
        |--------------------------------------------------------------------------
        | Online heartbeat
        |--------------------------------------------------------------------------
        */

        setInterval(
            sendHeartbeat,
            60000
        );


        /*
        |--------------------------------------------------------------------------
        | Immediately send when connection returns
        |--------------------------------------------------------------------------
        */

        window.addEventListener(
            'online',
            sendHeartbeat
        );


        /*
        |--------------------------------------------------------------------------
        | Optional initial heartbeat
        |--------------------------------------------------------------------------
        */

        sendHeartbeat();

    })();
</script>

  @include('partials.inventory_notif')
  @include('partials.qr_notif')

  @stack('scripts')
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</body>
</html>