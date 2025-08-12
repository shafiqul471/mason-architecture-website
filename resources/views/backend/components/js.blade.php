<!-- Jquery JS-->
<script src="{{ asset('backend') }}/vendor/jquery-3.2.1.min.js"></script>
<!-- Bootstrap JS-->
<script src="{{ asset('backend') }}/vendor/bootstrap-4.1/popper.min.js"></script>
<script src="{{ asset('backend') }}/vendor/bootstrap-4.1/bootstrap.min.js"></script>
<!-- Vendor JS       -->
<script src="{{ asset('backend') }}/vendor/slick/slick.min.js"></script>
<script src="{{ asset('backend') }}/vendor/wow/wow.min.js"></script>
<script src="{{ asset('backend') }}/vendor/animsition/animsition.min.js"></script>
<script src="{{ asset('backend') }}/vendor/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
<script src="{{ asset('backend') }}/vendor/counter-up/jquery.waypoints.min.js"></script>
<script src="{{ asset('backend') }}/vendor/counter-up/jquery.counterup.min.js"></script>
<script src="{{ asset('backend') }}/vendor/circle-progress/circle-progress.min.js"></script>
<script src="{{ asset('backend') }}/vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="{{ asset('backend') }}/vendor/chartjs/Chart.bundle.min.js"></script>
<script src="{{ asset('backend') }}/vendor/select2/select2.min.js"></script>

<!-- Main JS-->
<script src="{{ asset('backend') }}/js/main.js"></script>

<!-- custom Main Js_ss-->
<script src="{{ asset('backend') }}/js/custom-main.js"></script>

<!-- jQuery -->
{{-- <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script> --}}

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#example').DataTable();
        $('#categorydatatable').DataTable();
        $('#subc_datatable').DataTable();
        $('#project_datatable').DataTable();
        $('#team_datatable').DataTable();
        $('#contact_datatable').DataTable();
    });
</script>

{{-- toaster message show --}}
<link rel="stylesheet" type="text/css"href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
    // toastr
    @if (Session::has('message')) // message variable je kono name hote pare
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-center",
        }
        toastr.success("{{ session('message') }}");
    @endif

    @if (Session::has('message1')) // message variable je kono name hote pare
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-center",
        }
        toastr.error("{{ session('message1') }}");
    @endif
</script>
{{-- /toaster message show --}}


{{-- select2 jquery plugin --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select a category",
            allowClear: true
        });
    });
</script>
{{-- / select2 jquery plugin --}}

</body>

</html>
<!-- end document-->
