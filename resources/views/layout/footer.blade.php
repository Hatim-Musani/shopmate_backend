<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 footer-copyright">
                <p class="mb-0">Copyright {{ date('Y') }} © {{ config('app.name') }}.</p>
            </div>
        </div>
    </div>
</footer>
<div class="modal fade" id="tooltipmodal" tabindex="-1" role="dialog" aria-labelledby="tooltipmodal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ohh No!</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5>Are you sure you want to logout?</h5>
                {{-- <p class="mt-2">This triggers a popover on click.</p> --}}
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Stay</button>
                <a class="btn btn-primary"  href="{{ route('logout') }}">Logout</a>
            </div>
        </div>
    </div>
</div>
