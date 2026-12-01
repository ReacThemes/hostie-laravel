
    <div id="anywhere-home" class=""></div>
    <!-- Mobile menu area start -->
        @include('Frontend.Includes.Partials.mobileMenu')
    <!-- Mobile menu area end -->

    <!-- BACK TO TOP AREA START -->
        @include('Frontend.Includes.Partials.backToTop')
    <!-- BACK TO TOP AREA EDN -->

    <!-- All Plugin -->
    <script defer src="{{ asset_v('assets/js/plugins.min.js') }}"></script>
    <!-- main js -->
    <script defer src="{{ asset_v('assets/js/main.js') }}"></script>
    <!-- live domain search (availability + price from WHMCS), switched on in Admin > Site Settings > WHMCS -->
    @php $dsForm = whmcs_search_form(); @endphp
    @if ($dsForm['action'] !== '#' && ! empty(cms('global.whmcs.live_search')))
    <script defer src="{{ asset_v('assets/js/domain-search.js') }}" data-api="{{ whmcs_url('hostie_domain_check.php') }}" data-cart="{{ $dsForm['action'] }}" data-add="{{ whmcs_url('hostie_domain_add.php') }}"></script>
    @endif
</body>
</html>