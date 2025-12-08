$(document).ready(function(){$("#datatable").DataTable(),$("#datatable-buttons").DataTable({
    "order": [[ 0, "desc" ]],
    lengthChange:!1,buttons: [{
    extend: 'pdf',
    title: 'Alumni Registration Data Export',
    exportOptions: {
        columns: "thead th:not(.noExport)"
    }
},{
    extend: 'excel',
    title: 'Alumni Registration Data Export',
    exportOptions: {
        columns: "thead th:not(.noExport)"
    }
}, {
    extend: 'copy',
    title: 'Alumni Registration Data Export',
    exportOptions: {
        columns: "thead th:not(.noExport)"
    }
}, "colvis",
]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)")});
