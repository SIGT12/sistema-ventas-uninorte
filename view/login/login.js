// Mostrar / ocultar contraseña
$(document).on("click", ".btn-ojo", function () {
    var input = $("#usu_clave");
    var oculto = input.attr("type") === "password";
    input.attr("type", oculto ? "text" : "password");
    $(this).find("i").toggleClass("fa-eye fa-eye-slash");
});

// Iniciar sesión
$("#login_form").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: CTRL_LOGIN + "?op=login",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function (r) {
            if (r.status === "success") {
                window.location = r.redirect;
            } else {
                Swal.fire("Acceso denegado", r.message, "error");
            }
        },
        error: function () {
            Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
        }
    });
});

// Primer usuario (solo existe en la página cuando no hay usuarios)
$("#btnPrimerUsuario").on("click", function (e) {
    e.preventDefault();
    $("#modalPrimero").modal("show");
});

$("#primero_form").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
        url: CTRL_LOGIN + "?op=registrar_inicial",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function (r) {
            if (r.status === "success") {
                Swal.fire("Correcto", r.message, "success").then(function () { location.reload(); });
            } else {
                Swal.fire("Atención", r.message, "warning");
            }
        },
        error: function () {
            Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
        }
    });
});
