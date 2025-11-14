function init() {
    $("#form_inscripciones").on("submit", (e) => {
        guardarEditar(e);
    });
}

const ruta = "../../controllers/inscripciones.controllers.php?op=";

$().ready(() => {
    cargarLista();
});

var cargarLista = () => {
    var html = "";
    $.get(ruta + "todos", (inscripciones) => {
        inscripciones = JSON.parse(inscripciones);
        $.each(inscripciones, (index, insc) => {
            html += `<tr>
                <td>${index + 1}</td>
                <td>${insc.estudiante}</td>
                <td>${insc.curso}</td>
                <td>${insc.fecha_inscripcion}</td>
                <td>
                    <button class='btn btn-sm btn-danger' onclick='eliminar(${insc.id})'>
                        <i class='bx bx-trash'></i>
                    </button>
                </td>
            </tr>`;
        });
        $("#ListaInscripciones").html(html);
        
        if ($.fn.DataTable.isDataTable('#tablaInscripciones')) {
            $('#tablaInscripciones').DataTable().destroy();
        }
        
        $('#tablaInscripciones').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
            }
        });
    });
};

var cargarDatos = () => {
    // Cargar estudiantes
    $.get("../../controllers/estudiantes.controllers.php?op=todos", (estudiantes) => {
        estudiantes = JSON.parse(estudiantes);
        var htmlEstudiantes = '<option value="">Seleccione un estudiante</option>';
        $.each(estudiantes, (index, est) => {
            htmlEstudiantes += `<option value="${est.id}">${est.nombre} ${est.apellido}</option>`;
        });
        $("#id_estudiante").html(htmlEstudiantes);
    });

    // Cargar cursos
    $.get("../../controllers/cursos.controllers.php?op=todos", (cursos) => {
        cursos = JSON.parse(cursos);
        var htmlCursos = '<option value="">Seleccione un curso</option>';
        $.each(cursos, (index, curso) => {
            htmlCursos += `<option value="${curso.id}">${curso.nombre}</option>`;
        });
        $("#id_curso").html(htmlCursos);
    });
};

var guardarEditar = (e) => {
    e.preventDefault();
    var formData = new FormData($("#form_inscripciones")[0]);
    var accion = ruta + "insertar";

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
                    text: 'Inscripción registrada correctamente',
                    timer: 2000
                });
                cargarLista();
                limpiarModal();
            } else if (respuesta == "existe") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Advertencia',
                    text: 'El estudiante ya está inscrito en este curso'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo guardar la inscripción: ' + respuesta
                });
            }
        }
    });
};

var eliminar = (id) => {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción eliminará la inscripción",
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
                        text: 'Inscripción eliminada correctamente',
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
    document.getElementById("id_estudiante").value = "";
    document.getElementById("id_curso").value = "";
    $("#ModalInscripcion").modal("hide");
};

init();