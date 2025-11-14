function init() {
    $("#form_cursos").on("submit", (e) => {
        guardarEditar(e);
    });
}

const ruta = "../../controllers/cursos.controllers.php?op=";

$().ready(() => {
    cargarLista();
});

var cargarLista = () => {
    var html = "";
    $.get(ruta + "todos", (cursos) => {
        cursos = JSON.parse(cursos);
        $.each(cursos, (index, curso) => {
            html += `<tr>
                <td>${index + 1}</td>
                <td>${curso.nombre}</td>
                <td>${curso.descripcion || 'Sin descripción'}</td>
                <td>${curso.fecha_inicio}</td>
                <td>${curso.fecha_fin}</td>
                <td>
                    <button class='btn btn-sm btn-primary' data-bs-toggle="modal" data-bs-target="#ModalCurso" onclick='uno(${curso.id})'>
                        <i class='bx bx-edit'></i>
                    </button>
                    <button class='btn btn-sm btn-danger' onclick='eliminar(${curso.id})'>
                        <i class='bx bx-trash'></i>
                    </button>
                </td>
            </tr>`;
        });
        $("#ListaCursos").html(html);
        
        if ($.fn.DataTable.isDataTable('#tablaCursos')) {
            $('#tablaCursos').DataTable().destroy();
        }
        
        $('#tablaCursos').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
            }
        });
    });
};

var guardarEditar = (e) => {
    e.preventDefault();
    var formData = new FormData($("#form_cursos")[0]);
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
                    text: 'Curso guardado correctamente',
                    timer: 2000
                });
                cargarLista();
                limpiarModal();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo guardar el curso: ' + respuesta
                });
            }
        }
    });
};

var uno = (id) => {
    $.post(ruta + "uno", { id: id }, (curso) => {
        curso = JSON.parse(curso);
        document.getElementById("id").value = curso.id;
        document.getElementById("nombre").value = curso.nombre;
        document.getElementById("descripcion").value = curso.descripcion;
        document.getElementById("fecha_inicio").value = curso.fecha_inicio;
        document.getElementById("fecha_fin").value = curso.fecha_fin;
        document.getElementById("tituloModal").textContent = "Editar Curso";
    });
};

var eliminar = (id) => {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción eliminará el curso y todas sus inscripciones",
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
                        text: 'Curso eliminado correctamente',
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
    document.getElementById("descripcion").value = "";
    document.getElementById("fecha_inicio").value = "";
    document.getElementById("fecha_fin").value = "";
    document.getElementById("tituloModal").textContent = "Nuevo Curso";
    $("#ModalCurso").modal("hide");
};

init();