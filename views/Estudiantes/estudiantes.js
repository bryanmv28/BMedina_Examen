function init() {
    $("#form_estudiantes").on("submit", (e) => {
        guardarEditar(e);
    });
}

const ruta = "../../controllers/estudiantes.controllers.php?op=";

$().ready(() => {
    cargarLista();
});

var cargarLista = () => {
    var html = "";
    $.get(ruta + "todos", (estudiantes) => {
        estudiantes = JSON.parse(estudiantes);
        $.each(estudiantes, (index, est) => {
            html += `<tr>
                <td>${index + 1}</td>
                <td>${est.nombre}</td>
                <td>${est.apellido}</td>
                <td>${est.email}</td>
                <td>${est.fecha_nacimiento}</td>
                <td>
                    <button class='btn btn-sm btn-primary' data-bs-toggle="modal" data-bs-target="#ModalEstudiante" onclick='uno(${est.id})'>
                        <i class='bx bx-edit'></i>
                    </button>
                    <button class='btn btn-sm btn-danger' onclick='eliminar(${est.id})'>
                        <i class='bx bx-trash'></i>
                    </button>
                </td>
            </tr>`;
        });
        $("#ListaEstudiantes").html(html);
        
        if ($.fn.DataTable.isDataTable('#tablaEstudiantes')) {
            $('#tablaEstudiantes').DataTable().destroy();
        }
        
        $('#tablaEstudiantes').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
            }
        });
    });
};

var guardarEditar = (e) => {
    e.preventDefault();
    var formData = new FormData($("#form_estudiantes")[0]);
    var accion = "";
    var id = document.getElementById("id").value;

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
                    text: 'Estudiante guardado correctamente',
                    timer: 2000
                });
                cargarLista();
                limpiarModal();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo guardar el estudiante: ' + respuesta
                });
            }
        }
    });
};

var uno = (id) => {
    $.post(ruta + "uno", { id: id }, (estudiante) => {
        estudiante = JSON.parse(estudiante);
        document.getElementById("id").value = estudiante.id;
        document.getElementById("nombre").value = estudiante.nombre;
        document.getElementById("apellido").value = estudiante.apellido;
        document.getElementById("email").value = estudiante.email;
        document.getElementById("fecha_nacimiento").value = estudiante.fecha_nacimiento;
        document.getElementById("tituloModal").textContent = "Editar Estudiante";
    });
};

var eliminar = (id) => {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción eliminará el estudiante y todas sus inscripciones",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(ruta + "eliminar", { id: id }, (respuesta) => {
                respuesta = JSON.parse(respuesta);
                if (respuesta == "ok") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Eliminado',
                        text: 'Estudiante eliminado correctamente',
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
    document.getElementById("id").value = "";
    document.getElementById("nombre").value = "";
    document.getElementById("apellido").value = "";
    document.getElementById("email").value = "";
    document.getElementById("fecha_nacimiento").value = "";
    document.getElementById("tituloModal").textContent = "Nuevo Estudiante";
    $("#ModalEstudiante").modal("hide");
};

init();