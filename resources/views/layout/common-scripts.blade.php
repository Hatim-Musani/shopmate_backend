<script src="{{ asset('assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/vendors/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
<script src="{{ asset('assets/js/config.js') }}"></script>
@if ($isLogin && !in_array($routeName, $routes))
    <script src="{{ asset('assets/js/sidebar.js') }}"></script>
    <script src="{{ asset('assets/js/scrollbar/simplebar.js') }}"></script>
    <script src="{{ asset('assets/js/scrollbar/custom.js') }}"></script>
    <script src="{{ asset('assets/js/theme-customizer/customizer.js') }}"></script>
@endif
<script src="{{ asset('assets/js/vendors/select2/dist/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/plugin/choices.js/choices.js') }}"></script>
<script src="{{ asset('assets/js/vendors/flatpickr/dist/flatpickr.min.js') }}"></script>
<script src="{{ asset('assets/js/sweetalert/sweetalert2.min.js') }}"></script>
@stack('js')

<script src="{{ asset('assets/js/script.js') }}"></script>
<script src="{{ asset('assets/custom/js/custom-for-all.js') }}"></script>
@stack('custom-js')
