<!--**********************************
    Sidebar start
***********************************-->
<div class="dlabnav">
    <div class="dlabnav-scroll">
        <ul class="metismenu" id="menu">

            <li><a href="{{ url('/Index') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-controls-3"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li><a href="{{ url('/Kontak') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-user-9"></i>
                    <span class="nav-text">Kontak</span>
                </a>
            </li>
            <li><a href="{{ url('/Broadcast') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-send-1"></i>
                    <span class="nav-text">Broadcast</span>
                </a>
            </li>
            <li><a href="{{ url('/Riwayat') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-time"></i>
                    <span class="nav-text">Riwayat</span>
                </a>
            </li>
        </ul>
    </div>
</div>
<!--**********************************
    Sidebar end
***********************************-->

<style>
    .dlabnav .metismenu li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        margin: 2px 10px;
        border-radius: 10px;
        color: #495057;
        font-weight: 500;
        position: relative;
        transition: all 0.25s ease-in-out;
        overflow: hidden;
    }

    /* Garis indikator di sisi kiri, muncul saat hover/active */
    .dlabnav .metismenu li a::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background-color: #25d366;
        transform: scaleY(0);
        transform-origin: center;
        transition: transform 0.25s ease-in-out;
    }

    .dlabnav .metismenu li a i {
        font-size: 20px;
        transition: color 0.25s ease-in-out, transform 0.25s ease-in-out;
        color: #6c757d;
    }

    .dlabnav .metismenu li a:hover,
    .dlabnav .metismenu li a.mm-active,
    .dlabnav .metismenu li a:focus {
        background-color: rgba(37, 211, 102, 0.12);
        color: #128c3e;
    }

    .dlabnav .metismenu li a:hover::before,
    .dlabnav .metismenu li a.mm-active::before {
        transform: scaleY(1);
    }

    .dlabnav .metismenu li a:hover i,
    .dlabnav .metismenu li a.mm-active i {
        color: #25d366;
        transform: scale(1.1);
    }

    .dlabnav .metismenu li a .nav-text {
        transition: color 0.25s ease-in-out;
    }

    /* Override tambahan agar mm-active <li> dan sidebar hover jadi hijau */
    .dlabnav .metismenu > li.mm-active > a,
    .dlabnav .metismenu ul li.mm-active > a,
    .dlabnav .metismenu > li:hover > a,
    .dlabnav .metismenu ul a:hover,
    .dlabnav .metismenu ul a:focus {
        color: #128c3e !important;
        background-color: rgba(37, 211, 102, 0.12) !important;
    }

    .dlabnav .metismenu > li.mm-active > a i,
    .dlabnav .metismenu ul li.mm-active > a i,
    .dlabnav .metismenu ul a:hover i,
    .dlabnav .metismenu ul a.mm-active i {
        color: #25d366 !important;
    }
</style>