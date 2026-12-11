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
    tabla = $("#usuario_data").DataTable({
        "ajax": {
            url: CTRL_USUARIO + "?op=listar",
            type: "GET",
            dataType: "json",
            // El filtro se envía al servidor (busca por nombre o sesión, solo est = 1)
            data: function (d) { d.buscar = $("#buscar").val(); },
            error: function (e) { console.log(e.responseText); }
        },
        "searching": false,
        "lengthChange": false,
        "responsive": true,
        "pageLength": 10,
        "order": [[0, "asc"]],
        "columnDefs": [{ "orderable": false, "targets": [3, 4, 5, 6] }],
        "language": idioma
    });
});

// Búsqueda mientras se escribe
$("#buscar").on("keyup input", function () {
    clearTimeout(temporizador);
    temporizador = setTimeout(function () { tabla.ajax.reload(); }, 250);
});

// Mostrar / ocultar contraseña
$(document).on("click", "#modalmantenimiento .btn-ojo", function () {
    var input = $("#usu_clave");
    var oculto = input.attr("type") === "password";
    input.attr("type", oculto ? "text" : "password");
    $(this).find("i").toggleClass("fa-eye fa-eye-slash");
});

function modoNuevo() {
    $("#usuario_form")[0].reset();
    $("#usu_id").val("");
    $("#mdltitulo").html("Nuevo Registro");
    $("#lblClave").html('Contraseña: <span class="tx-danger">*</span>');
    $("#usu_clave").attr({ "required": true, "placeholder": "Ingrese Contraseña", "type": "password" });
    $("#btnGuardar").text("Guardar");
}

$(document).on("click", "#btnNuevo", function () {
    modoNuevo();
    $("#modalmantenimiento").modal("show");
});

$("#usuario_form").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: CTRL_USUARIO + "?op=guardaryeditar",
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
                Swal.fire("Error", "No se pudo guardar el usuario.", "error");
            }
        }
    });
});

function editar(usu_id) {
    $.post(CTRL_USUARIO + "?op=mostrar", { usu_id: usu_id }, function (r) {
        if (r.status !== "success") {
            Swal.fire("Atención", r.message, "warning");
            return;
        }
        modoNuevo();
        $("#usu_id").val(r.usu_id);
        $("#usu_nom").val(r.usu_nom);
        $("#usu_sesion").val(r.usu_sesion);
        // La contraseña almacenada nunca se muestra
        $("#usu_clave").val("").attr({ "required": false, "placeholder": "Dejar en blanco si no desea cambiar" });
        $("#lblClave").text("Nueva Contraseña:");
        $("#mdltitulo").html("Editar Usuario");
        $("#btnGuardar").text("Actualizar");
        $("#modalmantenimiento").modal("show");
    }, "json");
}

function eliminar(usu_id) {
    Swal.fire({
        title: "Eliminar usuario",
        text: "¿Desea eliminar este registro?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "No",
        reverseButtons: true
    }).then(function (result) {
        if (!result.isConfirmed) { return; }
        $.post(CTRL_USUARIO + "?op=eliminar", { usu_id: usu_id }, function (r) {
            tabla.ajax.reload();
            Swal.fire(r.status === "success" ? "Eliminado" : "Atención", r.message,
                      r.status === "success" ? "success" : "warning");
        }, "json");
    });
}
