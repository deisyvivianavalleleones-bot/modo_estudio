// js/todo.js

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector(".form-tarea");
    const lista = document.getElementById("lista-tareas");

    // Cuando el usuario agrega una tarea
    if (form) {
        form.addEventListener("submit", (e) => {
            const inputTitulo = form.querySelector("input[name='titulo']");
            const inputFecha = form.querySelector("input[name='fecha_entrega']");

            if (!inputTitulo.value.trim() || !inputFecha.value) {
                e.preventDefault();
                alert("Por favor ingresa un título y una fecha.");
            }
        });
    }

    // Confirmación al eliminar
    lista?.addEventListener("submit", (e) => {
        if (e.target.querySelector("button[name='eliminar']")) {
            if (!confirm("¿Seguro que deseas eliminar esta tarea?")) {
                e.preventDefault();
            }
        }
    });
});

function marcarCompletada(checkbox) {
    const tarea = checkbox.closest(".tarea-linea");
    const id = tarea.dataset.id;

    fetch("tareas.php", {
        method: "POST",
        body: new URLSearchParams({ id: id, completada: 1 })
    }).then(() => {
        tarea.style.transition = "opacity 0.4s, transform 0.4s";
        tarea.style.opacity = "0";
        tarea.style.transform = "translateX(20px)";
        setTimeout(() => tarea.remove(), 400);
    });
}
