var tabla;
var temporizador;

var idioma = {
    "sProcessing": "Procesando...",
    "sZeroRecords": "No se encontraron resultados",
    "sEmptyTable": "Ningún dato disponible en esta tabla",
    "sInfo": "Mostrando un total de _TOTAL_ registros",
    "sInfoEmpty": "Mostrando un total de 0 registros",
    "sLoadingRecords": "Cargando...",
    "oPaginate": { "sFirst": "Primero", "sLast": "Último", "sNext": "Siguiente", "sPrevious": "Anterior" }
};

$(document).ready(function () {
    tabla = $("#producto_data").DataTable({
        "ajax": {
            url: CTRL_PRODUCTO + "?op=listar",
            type: "GET",
            dataType: "json",
            error: function (e) { console.log(e.responseText); }
        },
        "dom": "lrtip",
        "lengthChange": false,
        "responsive": true,
        "pageLength": 10,
        "order": [[0, "asc"]],
        "columnDefs": [{ "orderable": false, "targets": [2, 3, 4] }],
        "language": idioma
    });
});

// Filtro mientras se escribe
$("#buscar").on("keyup input", function () {
    clearTimeout(temporizador);
    var valor = this.value;
    temporizador = setTimeout(function () { tabla.search(valor).draw(); }, 200);
});

$(document).on("click", "#btnNuevo", function () {
    $("#producto_form")[0].reset();
    $("#prod_id").val("");
    $("#mdltitulo").html("Nuevo Registro");
    $("#btnGuardar").text("Guardar");
    $("#modalmantenimiento").modal("show");
});

$("#producto_form").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: CTRL_PRODUCTO + "?op=guardaryeditar",
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (r) {
            if (r.status === "success") {
                $("#modalmantenimiento").modal("hide");
                tabla.ajax.reload();
                Swal.fire("Correcto", r.message, "success");
            } else {
                Swal.fire("Atención", r.message, "warning");
            }
        },
        error: function (xhr) {
            if (xhr.status !== 401) {
                Swal.fire("Error", "No se pudo guardar el producto.", "error");
            }
        }
    });
});

function editar(prod_id) {
    $.post(CTRL_PRODUCTO + "?op=mostrar", { prod_id: prod_id }, function (r) {
        if (r.status !== "success") {
            Swal.fire("Atención", r.message, "warning");
            return;
        }
        $("#prod_id").val(r.prod_id);
        $("#prod_nom").val(r.prod_nom);
        $("#mdltitulo").html("Editar Producto");
        $("#btnGuardar").text("Actualizar");
        $("#modalmantenimiento").modal("show");
    }, "json");
}

function eliminar(prod_id) {
    Swal.fire({
        title: "Eliminar producto",
        text: "¿Desea eliminar este registro?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "No",
        reverseButtons: true
    }).then(function (result) {
        if (!result.isConfirmed) { return; }
        $.post(CTRL_PRODUCTO + "?op=eliminar", { prod_id: prod_id }, function (r) {
            tabla.ajax.reload();
            Swal.fire(r.status === "success" ? "Eliminado" : "Atención", r.message,
                      r.status === "success" ? "success" : "warning");
        }, "json");
    });
}
