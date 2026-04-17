<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script> -->

<!-- <script src="{{ asset('public/quickadmin/js') }}/popper.min.js"></script> -->
<script src="{{ asset('public/quickadmin/bootstrap-5.2.3-dist/js') }}/bootstrap.bundle.min.js"></script>

<script type="text/javascript">
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
<!-- Bootstrap 5.3 JavaScript Bundle for Popover-->
<!-- <script src="{{ asset('public/quickadmin/js') }}/popper.min.js"></script> -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
        var popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
    });
</script>

<script src="https://www.google.com/recaptcha/api.js"></script>
<!-- <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha_v3.siteKey') }}"></script> -->

<!-- <script src="{{ asset('public/quickadmin/bootstrap-5.2.3-dist/js') }}/bootstrap.js"></script> -->
<script src="{{ asset('public/quickadmin/js') }}/jquery-3.7.1.js"></script>
<script src="{{ asset('public/quickadmin/js') }}/dataTables-2.0.2.js"></script> <!-- show the search in table and iDisplayLength (100/page)-->
<script src="{{ asset('public/quickadmin/js') }}/dataTables-2.0.2.bootstrap5.js"></script> <!-- arrange the search in table -->

<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script src="{{ asset('public/quickadmin/js') }}/chart.js"></script>
<script src="{{ asset('public/quickadmin/js') }}/bootstrap-datepicker-1.3.0.js"></script>

<script type="text/javascript" src="{{ asset('public/quickadmin/js/reports') }}/2.9.2-semantic.min.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js/reports') }}/2.0.8-js-dataTables.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js/reports') }}/2.0.8-js-dataTables.semanticui.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js/reports') }}/3.0.2-js-dataTables.buttons.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js/reports') }}/3.0.2-js-buttons.semanticui.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js/reports') }}/3.10.1-jszip.min.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js/reports') }}/0.2.7-vfs_fonts.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js/reports') }}/3.0.2-js-buttons.html5.min.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js/reports') }}/3.0.2-js-buttons.print.min.js"></script>

<script src="https://cdn.datatables.net/responsive/3.0.2/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.2/js/responsive.bootstrap5.js"></script>

<!-- <script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/timepicker.js"></script> -->

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        const menuItems = document.querySelectorAll('.menu-item');
        const sidebar = document.getElementById('sidebar-nav');
        
        menuItems.forEach(item => {
            item.addEventListener('click', function () {
                if (window.innerWidth < 768) { // Adjust breakpoint as needed
                    bootstrap.Collapse.getInstance(sidebar).hide();
                }
            });
        });
    });

</script>

<script type="text/javascript" >

    $('#example').DataTable({
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
        }
    },
    pageLength: 100, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script>
    const timezone = @json($settings->timezone ?? '');

    function updateClock() {
        const now = new Date();

        // Get date adjusted to timezone
        const date = new Date(
            now.toLocaleString("en-US", { timeZone: timezone })
        );

        // Weekday (English)
        const weekday = date.toLocaleDateString("en-GB", {
            weekday: "long",
            timeZone: timezone
        });

        // Date & Time: YYYY-MM-DD HH:mm:ss
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, "0");
        const d = String(date.getDate()).padStart(2, "0");

        const hh = String(date.getHours()).padStart(2, "0");
        const mm = String(date.getMinutes()).padStart(2, "0");
        const ss = String(date.getSeconds()).padStart(2, "0");

        const dateTime = `${y}-${m}-${d} ${hh}:${mm}:${ss}`;

        document.getElementById("weekday").innerHTML = weekday;
        document.getElementById("live-clock").innerHTML = dateTime;
    }

    updateClock();
    setInterval(updateClock, 1000);
</script>


@yield('javascript')
@yield('javascripts')
@yield('script')
@yield('scripts')

<!-- <script>
$('#datepicker').datepicker({
    multidate: true,
    format: 'yyyy-mm-dd',
});
</script>

<script type="text/javascript">
$('#startDate').datetimepicker({
    dateFormat: "yy-mm-dd",
    timeFormat:  "HH:mm:ss"
});
</script> -->

<!-- <script>
$('#example').DataTable();
</script> -->

<!-- <script type="text/javascript">
$('#leaveDateFrom').datetimepicker({
    dateFormat: "yy-mm-dd",
    timeFormat:  "HH:mm:ss"
});
</script>

<script type="text/javascript">
$('#leaveDateTo').datetimepicker({
    dateFormat: "yy-mm-dd",
    timeFormat:  "HH:mm:ss"
});
</script> -->

<script type="text/javascript">
    $(document).keypress(
  function(event){
    if (event.which == '13') {
      event.preventDefault();
    }
});
</script>