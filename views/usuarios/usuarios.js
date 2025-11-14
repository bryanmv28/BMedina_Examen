function init() {
    $("#form_usuarios").on("submit", (e) => {
        guardarEditar(e);
    });
}

const ruta = "../../controllers/usuario.controllers.php?op=";

$().ready(() => {
    cargarLista();
});

var cargarLista = () => {
    var html = "";
    $.get(ruta + "todos", (usuarios) => {
        usuarios = JSON.parse(usuarios);
        $.each(usuarios, (index, usuario) => {
            html += `<tr>
                <td>${index + 1}</td>
                <td>${usuario.nombre_usuario}</td>
                <td><span class="badge bg-primary">${usuario.rol_nombre}</span></td>
                <td>${usuario.fecha_creacion}</td>
                <td>
                    <button class='btn btn-sm btn-primary' data-bs-toggle="modal" data-bs-target="#ModalUsuarios" onclick='uno(${usuario.id})'>
                        <i class='bx bx-edit'></i>
                    </button>
                    <button class='btn btn-sm btn-danger' onclick='eliminar(${usuario.id})'>
                        <i class='bx bx-trash'></i>
                    </button>
                </td>
            </tr>`;
        });
        $("#ListaUsuarios").html(html);
        
        if ($.fn.DataTable.isDataTable('#tablaUsuarios')) {
            $('#tablaUsuarios').DataTable().destroy();
        }
        
        $('#tablaUsuarios').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
            }
        });
    });
};

var guardarEditar = (e) => {
    e.preventDefault();
    var formData = new FormData($("#form_usuarios")[0]);
    var accion = "";
    var id = document.getElementById("idUsuarios").value;

    if (parseInt(id) > 0) {
        accion = ruta + "actualizar";
    } else {
        accion = ruta + "insertar";
    }

    $.ajax({
        url: accion,
        type: "post",
        data: formData,
        processData: false,
        contentType: false,
        cache: false,
        success: (respuesta) => {
            respuesta = JSON.parse(respuesta);
            if (respuesta == "ok") {
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: 'Usuario guardado correctamente',
                    timer: 2000
                });
                cargarLista();
                limpiarModal();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo guardar el usuario: ' + respuesta
                });
            }
        }
    });
};

var uno = async (idUsuarios) => {
    await cargarRoles();
    $.post(ruta + "uno", { idUsuarios: idUsuarios }, (usuario) => {
        usuario = JSON.parse(usuario);
        document.getElementById("idUsuarios").value = usuario.id;
        document.getElementById("NombreUsuario").value = usuario.nombre_usuario;
        document.getElementById("id_rol").value = usuario.id_rol;
        document.getElementById("contrasenia").value = "";
        document.getElementById("contrasenia").removeAttribute('required');
        document.getElementById("tituloModal").textContent = "Editar Usuario";
    });
};

var cargarRoles = () => {
    return new Promise((resolve, reject) => {
        var html = '<option value="">Seleccione un rol</option>';
        $.post("../../controllers/roles.controllers.php?op=todos", (roles) => {
            roles = JSON.parse(roles);
            $.each(roles, (index, rol) => {
                html += `<option value="${rol.id}">${rol.nombre}</option>`;
            });
            $("#id_rol").html(html);
            resolve();
        }).fail((error) => {
            reject(error);
        });
    });
};

var eliminar = (idUsuarios) => {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción eliminará el usuario",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(ruta + "eliminar", { idUsuarios: idUsuarios }, (respuesta) => {
                respuesta = JSON.parse(respuesta);
                if (respuesta == "ok") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Eliminado',
                        text: 'Usuario eliminado correctamente',
                        timer: 2000
                    });
                    cargarLista();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo eliminar: ' + respuesta
                    });
                }
            });
        }
    });
};

var limpiarModal = () => {
    document.getElementById("idUsuarios").value = "";
    document.getElementById("NombreUsuario").value = "";
    document.getElementById("contrasenia").value = "";
    document.getElementById("id_rol").value = "";
    document.getElementById("contrasenia").setAttribute('required', 'required');
    document.getElementById("tituloModal").textContent = "Nuevo Usuario";
    $("#ModalUsuarios").modal("hide");
};

init();