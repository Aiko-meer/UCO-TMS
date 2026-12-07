@include ('admin.assets.headers')

    <body class="layout-app layout-sticky-subnav ">

        <div class="preloader">
            <div class="sk-chase">
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
            </div>

            <!-- <div class="sk-bounce">
    <div class="sk-bounce-dot"></div>
    <div class="sk-bounce-dot"></div>
  </div> -->

            <!-- More spinner examples at https://github.com/tobiasahlin/SpinKit/blob/master/examples.html -->
        </div>

        <div class="mdk-drawer-layout js-mdk-drawer-layout"
             data-push
             data-responsive-width="992px">
            <div class="mdk-drawer-layout__content page-content">

                <!-- Header -->

                @include ('admin.assets.headnavbar')

                <!-- // END Header -->

                <!-- Page hero -->
                <style>
                    .dash-hero {
                        position: relative;
                        overflow: hidden;
                        border-bottom: 1px solid #E3E9DB;
                        background: radial-gradient(130% 220% at 0% 0%, #FFFDF8 0%, #F7F4EA 58%, #F1EFE4 100%);
                    }
                    .dash-hero::after {
                        content: '';
                        position: absolute;
                        top: -180px;
                        right: -120px;
                        width: 420px;
                        height: 420px;
                        border-radius: 50%;
                        background: radial-gradient(circle, rgba(201, 162, 75, .14), rgba(201, 162, 75, 0) 66%);
                        pointer-events: none;
                    }
                    .dash-hero__inner {
                        position: relative;
                        z-index: 1;
                        padding: 24px 0 26px;
                    }
                    .dash-breadcrumb {
                        display: flex;
                        align-items: center;
                        gap: 4px;
                        margin: 0 0 12px;
                        padding: 0;
                        list-style: none;
                        color: #8CA08D;
                        font-size: 12px;
                        font-weight: 600;
                    }
                    .dash-breadcrumb a { color: #6B8F71; text-decoration: none; }
                    .dash-breadcrumb a:hover { color: #1F3D2B; text-decoration: none; }
                    .dash-breadcrumb .material-icons { color: #B9CDB8; font-size: 15px; }
                    .dash-breadcrumb .is-current { color: #3F5645; }
                    .dash-hero__row {
                        display: flex;
                        align-items: flex-end;
                        justify-content: space-between;
                        flex-wrap: wrap;
                        gap: 18px;
                    }
                    .dash-eyebrow {
                        margin: 0 0 7px;
                        color: #A8853A;
                        font-size: 10.5px;
                        font-weight: 700;
                        letter-spacing: .16em;
                        text-transform: uppercase;
                    }
                    .dash-title {
                        margin: 0;
                        color: #122418;
                        font-family: "Fraunces", Georgia, serif;
                        font-size: clamp(26px, 3vw, 34px);
                        font-weight: 600;
                        letter-spacing: -.02em;
                        line-height: 1.1;
                    }
                    .dash-subtitle {
                        margin: 9px 0 0;
                        max-width: 52ch;
                        color: #6B8F71;
                        font-size: 13.5px;
                    }
                    .dash-hero__meta { display: flex; flex-wrap: wrap; gap: 10px; }
                    .dash-chip {
                        display: flex;
                        flex-direction: column;
                        gap: 3px;
                        min-width: 128px;
                        padding: 10px 14px;
                        border: 1px solid #DCE7D8;
                        border-radius: 12px;
                        background: #FFFDF8;
                        box-shadow: 0 1px 2px rgba(15, 30, 19, .04);
                    }
                    .dash-chip__label {
                        color: #8CA08D;
                        font-size: 10px;
                        font-weight: 700;
                        letter-spacing: .11em;
                        text-transform: uppercase;
                    }
                    .dash-chip__value { color: #1C2E21; font-size: 13.5px; font-weight: 600; }
                    .dash-chip__value--muted { color: #5E7461; font-weight: 500; }
                    @media (max-width: 575.98px) {
                        .dash-hero__inner { padding: 18px 0 20px; }
                        .dash-hero__meta { width: 100%; }
                        .dash-chip { flex: 1 1 0; min-width: 0; }
                    }
                </style>

                <div class="dash-hero">
                    <div class="dash-hero__inner container-fluid page__container">
                        <nav class="dash-breadcrumb" aria-label="Breadcrumb">
                            <a href="{{ route('admin.home') }}">Home</a>
                            <i class="material-icons" aria-hidden="true">chevron_right</i>
                            <span class="is-current" aria-current="page">Dashboard</span>
                        </nav>

                        <div class="dash-hero__row">
                            <div>
                                <p class="dash-eyebrow">University Communication Office</p>
                                <h1 class="dash-title">Tasks Dashboard</h1>
                                <p class="dash-subtitle">
                                    Monitor request activity across content, creative and administrative services at a glance.
                                </p>
                            </div>

                            <div class="dash-hero__meta">
                                <div class="dash-chip">
                                    <span class="dash-chip__label">Reporting year</span>
                                    <span class="dash-chip__value">{{ $year ?? now()->year }}</span>
                                </div>
                                <div class="dash-chip">
                                    <span class="dash-chip__label">Generated</span>
                                    <span class="dash-chip__value dash-chip__value--muted">{{ now()->format('M d, Y · g:i A') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container-fluid page__container">
                    <div class="page-section">

                        <!--overview-->
                        @include ('admin.assets.overview')

                        <!--per-account new requests-->
                        @include ('admin.assets.new-requests')
                        

                    </div>
                </div>

            </div>
            <!-- // END drawer-layout__content -->

            <!-- drawer -->
            @include ('admin.assets.sidebar')
            <!-- // END drawer -->
        </div>
        <!-- // END drawer-layout -->

        <!-- App Settings FAB -->
       @include ('admin.assets.footer')

    </body>

</html>