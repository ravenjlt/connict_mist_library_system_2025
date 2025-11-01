<script type="text/javascript" src="{{ asset('mainfrontend/plugins/jquery/dist/jquery.min.js') }}"></script>

<style>
    .wrapper {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        -webkit-transform: translate(-50%, -50%);
        animation: fadeIn 1000ms ease;
        -webkit-animation: fadeIn 1000ms ease;

    }

    h1 {
        font-size: 64px;
        font-family: 'Poppins', sans-serif;
        margin-bottom: 0;
        line-height: 1;
        font-weight: 700;
    }

    .dot {
        color: var(--secondary-color);
    }

    p {
        text-align: center;
        margin: 18px;
        font-family: 'Muli', sans-serif;
        font-weight: normal;
    }
</style>

<section class="dashboard section bg-gray">
    <div class="container">
        <div class="advance-search" style="height: 440px">
            <div class="row">
                <div class="wrapper text-center">
                    <h1>Coming soon<span class="dot">.</span></h1>
                    <p>Stay tuned for updates.</p>
                </div>
            </div>
        </div>
    </div>
</section>
