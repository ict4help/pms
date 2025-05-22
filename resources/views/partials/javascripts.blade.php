<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script> -->

<!-- <script src="{{ url('quickadmin/js') }}/popper.min.js"></script> -->
<script src="{{ url('quickadmin/bootstrap-5.2.3-dist/js') }}/bootstrap.bundle.min.js"></script>

<script type="text/javascript">
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
<!-- Bootstrap 5.3 JavaScript Bundle for Popover-->
<!-- <script src="{{ url('quickadmin/js') }}/popper.min.js"></script> -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
        var popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
    });
</script>

<!-- <script src="{{ url('quickadmin/bootstrap-5.2.3-dist/js') }}/bootstrap.js"></script> -->
<script src="{{ url('quickadmin/js') }}/jquery-3.7.1.js"></script>
<script src="{{ url('quickadmin/js') }}/dataTables-2.0.2.js"></script> <!-- show the search in table and iDisplayLength (100/page)-->
<script src="{{ url('quickadmin/js') }}/dataTables-2.0.2.bootstrap5.js"></script> <!-- arrange the search in table -->

<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script src="{{ url('quickadmin/js') }}/chart.js"></script>
<script src="{{ url('quickadmin/js') }}/bootstrap-datepicker-1.3.0.js"></script>

<script type="text/javascript" src="{{ url('quickadmin/js/reports') }}/2.9.2-semantic.min.js"></script>
<script type="text/javascript" src="{{ url('quickadmin/js/reports') }}/2.0.8-js-dataTables.js"></script>
<script type="text/javascript" src="{{ url('quickadmin/js/reports') }}/2.0.8-js-dataTables.semanticui.js"></script>
<script type="text/javascript" src="{{ url('quickadmin/js/reports') }}/3.0.2-js-dataTables.buttons.js"></script>
<script type="text/javascript" src="{{ url('quickadmin/js/reports') }}/3.0.2-js-buttons.semanticui.js"></script>
<script type="text/javascript" src="{{ url('quickadmin/js/reports') }}/3.10.1-jszip.min.js"></script>
<script type="text/javascript" src="{{ url('quickadmin/js/reports') }}/0.2.7-vfs_fonts.js"></script>
<script type="text/javascript" src="{{ url('quickadmin/js/reports') }}/3.0.2-js-buttons.html5.min.js"></script>
<script type="text/javascript" src="{{ url('quickadmin/js/reports') }}/3.0.2-js-buttons.print.min.js"></script>

<script src="https://cdn.datatables.net/responsive/3.0.2/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.2/js/responsive.bootstrap5.js"></script>

<script type="text/javascript" src="{{ url('quickadmin/js') }}/timepicker.js"></script>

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
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script type="text/javascript" >

    $('#exampleProjectDashboard').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    //columnDefs: [{ width: '4%', targets: 3 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script type="text/javascript" >

    $('#exampleTaskDashboard').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    //columnDefs: [{ width: '4%', targets: 3 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script type="text/javascript" >

    $('#exampleContactDashboard').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    //columnDefs: [{ width: '4%', targets: 3 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script type="text/javascript" >

    $('#exampleCustomerDashboard').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    //columnDefs: [{ width: '4%', targets: 3 }] //the width of an column (e.g. 0 is first one)

});
</script>

@yield('javascript')

<script>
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
</script>

<!-- <script>
$('#example').DataTable();
</script> -->

<script type="text/javascript">
    $(document).keypress(
  function(event){
    if (event.which == '13') {
      event.preventDefault();
    }
});
</script>

<script src="{{ url('quickadmin/js') }}/timepicker.js"></script>

<script type="text/javascript">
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
</script>

