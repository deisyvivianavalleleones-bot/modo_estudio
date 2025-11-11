// js/notificaciones.js
document.addEventListener("DOMContentLoaded", () => {
    // Pedir permiso al usuario para mostrar notificaciones
    if (Notification.permission !== "granted") {
        Notification.requestPermission();
    }

    // ======== TAREAS ========
    const tareas = document.querySelectorAll("#lista-tareas li");
    tareas.forEach(li => {
        const texto = li.textContent;
        const fechaTexto = texto.match(/\d{4}-\d{2}-\d{2}/); // buscar fecha tipo "2025-10-14"
        if (!fechaTexto) return;

        const fechaTarea = new Date(fechaTexto[0]);
        const hoy = new Date();

        // Si la tarea es para hoy
        if (
            fechaTarea.getFullYear() === hoy.getFullYear() &&
            fechaTarea.getMonth() === hoy.getMonth() &&
            fechaTarea.getDate() === hoy.getDate()
        ) {
            mostrarNotificacion("📘 Tarea pendiente", texto);
        }
    });

    // ======== CLASES ========
    const clases = document.querySelectorAll(".lista-horario li strong");
    clases.forEach(c => {
        const texto = c.textContent;
        const padre = c.parentElement;
        const horaInicio = padre.innerText.match(/\d{2}:\d{2}/);
        if (!horaInicio) return;

        const horaClase = horaInicio[0];
        const ahora = new Date();
        const horaActual = ahora.toTimeString().substring(0, 5);

        // Si estamos dentro de los 10 minutos antes de la clase
        const [h1, m1] = horaClase.split(":").map(Number);
        const [h2, m2] = horaActual.split(":").map(Number);
        const diff = (h1 * 60 + m1) - (h2 * 60 + m2);

        if (diff >= 0 && diff <= 10) {
            mostrarNotificacion("📚 Clase próxima", `Tienes ${texto} a las ${horaClase}`);
        }
    });
});

// Función general para mostrar notificaciones
function mostrarNotificacion(titulo, cuerpo) {
    if (Notification.permission === "granted") {
        new Notification(titulo, {
            body: cuerpo,
            icon: "imagen/notification.jpg" // opcional, puedes poner tu ícono
        });
    }
   
}
 // ======== RECORDATORIO POR HORA EXACTA ========
setInterval(() => {
    const ahora = new Date();
    document.querySelectorAll(".bloque-dia li").forEach(li => {
        const texto = li.textContent;
        const fechaMatch = texto.match(/\d{4}-\d{2}-\d{2}/);
        if (!fechaMatch) return;

        const fechaTarea = new Date(fechaMatch[0]);
        if (
            fechaTarea.getFullYear() === ahora.getFullYear() &&
            fechaTarea.getMonth() === ahora.getMonth() &&
            fechaTarea.getDate() === ahora.getDate() &&
            ahora.getHours() === 8 && ahora.getMinutes() === 0 // ejemplo: 08:00
        ) {
            mostrarNotificacion("📘 Recordatorio de tarea", texto);
        }
    });
}, 60000);

