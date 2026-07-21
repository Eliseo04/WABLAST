<!--*******************
    Global Loader Start
********************-->
<div id="preloader">
    <div class="wablast-loader">

        <div class="wablast-spinner"></div>

        <h3 class="wablast-title">
    <span class="wa">WA</span><span class="zap">ZAP</span>
</h3>

        <p class="wablast-subtitle">
            Memuat halaman...
        </p>

    </div>
</div>

<style>
#preloader{
    position: fixed;
    inset: 0;
    background: rgba(255,255,255,.97);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 999999;
}

.wablast-loader{
    text-align:center;
}

.wablast-spinner{
    width:65px;
    height:65px;
    border:5px solid #E4EAF1;
    border-top:5px solid #25d366;
    border-radius:50%;
    animation:wablastSpin .8s linear infinite;
    margin:auto;
}

.wablast-title{
    margin-top:20px;
    font-size:24px;
    font-weight:700;
    letter-spacing:2px;
    margin-bottom:6px;
}

.wablast-title .wa{
    color:#212529; /* Hitam */
}

.wablast-title .zap{
    color:#25D366; /* Hijau WhatsApp */
}

.wablast-subtitle{
    margin:0;
    color:#6c757d;
    font-size:14px;
}

@keyframes wablastSpin{
    from{
        transform:rotate(0deg);
    }
    to{
        transform:rotate(360deg);
    }
}
</style>

<!--*******************
    Global Loader End
********************-->