<script src="{{ asset('VORA') }}/vendor/global/global.min.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/vendor/bootstrap-select/dist/js/bootstrap-select.min.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/vendor/chart.js/Chart.bundle.min.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/vendor/owl-carousel/owl.carousel.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/vendor/peity/jquery.peity.min.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/vendor/jquery-nice-select/js/jquery.nice-select.min.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/vendor/apexchart/apexchart.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/js/dashboard/dashboard-1.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/js/custom.min.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/js/dlabnav-init.js" type="text/javascript"></script>
<script src="{{ asset('VORA') }}/js/demo.js" type="text/javascript"></script>

<script>
    /**
     * Menyembunyikan loader
     */
    function hidePreloader() {
        setTimeout(function () {
            $("#preloader").fadeOut(300);
        }, 300);
    }

    /**
     * Menampilkan loader
     */
    function showPreloader() {
        $("#preloader").stop(true, true).fadeIn(150);
    }

    // Saat halaman selesai dimuat
    window.addEventListener("load", hidePreloader);

    // Saat menggunakan tombol Back / Forward browser (bfcache)
    window.addEventListener("pageshow", function () {
        $("#preloader").hide();
    });

    // Saat klik link yang benar-benar pindah halaman
    $(document).on("click", "a", function () {

        const href = $(this).attr("href");

        // Tidak memiliki href
        if (!href) return;

        // Abaikan link dummy
        if (
            href === "#" ||
            href.startsWith("javascript:") ||
            href.startsWith("mailto:") ||
            href.startsWith("tel:")
        ) {
            return;
        }

        // Abaikan tab baru
        if ($(this).attr("target") === "_blank") return;

        // Abaikan dropdown Bootstrap
        if ($(this).is("[data-bs-toggle],[data-toggle]")) return;

        // Abaikan jika masih di halaman yang sama
        const currentUrl = window.location.origin + window.location.pathname + window.location.search;
        const targetUrl = this.href;

        if (currentUrl === targetUrl) return;

        showPreloader();
    });
</script>

@stack('scripts')