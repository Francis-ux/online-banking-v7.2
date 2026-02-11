<!-- Page Footer -->
<footer class="section footer-2">
    <div class="container">
        <div class="row row-40">
            <div class="col-md-6">
                <a class="footer-logo" href="/"><img src="{{ asset(config('app.assets.logo_light')) }}" alt=""
                        width="200" height="45" /></a>
                <p>
                    {{ config('app.name') }} is the leading financial establishment
                    providing high-quality international banking services. We are
                    always ready to partner with you by offering full financial
                    support to individuals and companies worldwide.
                </p>
            </div>

            <div class="col-md-6">
                <h5 class="title">Contact Information</h5>
                <ul class="contact-box">
                    @if (config('app.address'))
                        <li>
                            <div class="unit unit-horizontal unit-spacing-xxs">
                                <div class="unit-left">
                                    <span class="fa fa-map-marker"></span>
                                </div>
                                <div class="unit-body">
                                    <ul class="list-phones">
                                        {{ config('app.address') }}
                                    </ul>
                                </div>
                            </div>
                        </li>
                    @endif
                    @if (config('app.phone'))
                        <li>
                            <div class="unit unit-horizontal unit-spacing-xxs">
                                <div class="unit-left">
                                    <span class="fa fa-phone"></span>
                                </div>
                                <div class="unit-body">
                                    <ul class="list-phones">
                                        {{ config('app.phone') }}
                                    </ul>
                                </div>
                            </div>
                        </li>
                    @endif
                    @if (config('app.email'))
                        <li>
                            <div class="unit unit-horizontal unit-spacing-xxs">
                                <div class="unit-left">
                                    <span class="fa fa-message"></span>
                                </div>
                                <div class="unit-body">
                                    {{ config('app.email') }}
                                </div>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
        <!-- Rights-->
        <p class="rights">
            <span>&copy;&nbsp; </span>
            <span class="copyright-year"></span>
            <span>&nbsp;</span>
            <span>All rights reserved.</span>
        </p>
    </div>
</footer>
