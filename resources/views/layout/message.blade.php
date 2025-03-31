@if(session('success'))
    <script>
        showSuccess("{{ session('success') }}");
    </script>
@endif

@if(session('error'))
    <script>
        showError("{{ session('error') }}");
    </script>
@endif
