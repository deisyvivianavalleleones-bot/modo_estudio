document.addEventListener("DOMContentLoaded", () => {
    const checkboxes = document.querySelectorAll('#lista-tareas input[type="checkbox"]');
    checkboxes.forEach(cb => {
        cb.addEventListener('change', () => {
            if (cb.checked) cb.parentElement.style.textDecoration = 'line-through';
            else cb.parentElement.style.textDecoration = 'none';
        });
    });

    console.log("✅ Panel de Modo Estudio listo");
});
document.addEventListener("DOMContentLoaded", () => {
    // Toggle entre secciones
    const btnTareas = document.getElementById("btn-tareas");
    const btnHorario = document.getElementById("btn-horario");
    const secTareas = document.getElementById("seccion-tareas");
    const secHorario = document.getElementById("seccion-horario");

    btnTareas.addEventListener("click", () => {
        secTareas.classList.add("visible");
        secHorario.classList.add("oculto");
        btnTareas.classList.add("activo");
        btnHorario.classList.remove("activo");
    });

    btnHorario.addEventListener("click", () => {
        secHorario.classList.remove("oculto");
        secTareas.classList.remove("visible");
        btnHorario.classList.add("activo");
        btnTareas.classList.remove("activo");
    });

    // Mostrar detalle de tarea al hacer clic
    const notas = document.querySelectorAll(".nota");
    const detalle = document.getElementById("detalle-tarea");

    notas.forEach(nota => {
        nota.addEventListener("click", () => {
            document.getElementById("detalle-titulo").textContent = nota.querySelector("h3").textContent;
            document.getElementById("detalle-descripcion").textContent = nota.dataset.descripcion || "Sin descripción";
            document.getElementById("detalle-fecha").textContent = nota.dataset.fecha;
            detalle.classList.remove("oculto");
        });
    });

    // Cerrar panel si se hace clic fuera
    document.addEventListener("click", e => {
        if (!detalle.contains(e.target) && !e.target.classList.contains("nota")) {
            detalle.classList.add("oculto");
        }
    });

    // Cambiar vista semanal / mensual
    const btnSemanal = document.getElementById("btn-semanal");
    const btnMensual = document.getElementById("btn-mensual");
    const vistaSemanal = document.getElementById("vista-semanal");
    const vistaMensual = document.getElementById("vista-mensual");

    btnSemanal.addEventListener("click", () => {
        vistaSemanal.classList.add("visible");
        vistaMensual.classList.remove("visible");
        btnSemanal.classList.add("activo");
        btnMensual.classList.remove("activo");
    });

    btnMensual.addEventListener("click", () => {
        vistaMensual.classList.add("visible");
        vistaSemanal.classList.remove("visible");
        btnMensual.classList.add("activo");
        btnSemanal.classList.remove("activo");
    });

    // Generar vista mensual
    const cal = document.querySelector(".calendario");
    if (cal) {
        const hoy = new Date();
        const mes = hoy.getMonth();
        const anio = hoy.getFullYear();
        const diasMes = new Date(anio, mes + 1, 0).getDate();

        for (let d = 1; d <= diasMes; d++) {
            const celda = document.createElement("div");
            celda.textContent = d;
            // Si hay tarea con esa fecha, marcar con punto
            document.querySelectorAll(".nota").forEach(nota => {
                const fecha = nota.dataset.fecha;
                if (fecha) {
                    const fechaObj = new Date(fecha);
                    if (fechaObj.getDate() === d && fechaObj.getMonth() === mes) {
                        celda.classList.add("tiene-tarea");
                    }
                }
            });
            cal.appendChild(celda);
        }
    }
});
document.addEventListener("DOMContentLoaded", () => {
  const tareas = document.querySelectorAll("#lista-tareas li");
  const detalle = document.createElement("div");
  detalle.className = "detalle-tarea";
  document.body.appendChild(detalle);

  tareas.forEach(li => {
    li.addEventListener("click", () => {
      const titulo = li.querySelector("label")?.textContent || li.textContent.trim();
      const fecha = li.querySelector("small")?.textContent || "";
      const desc = li.getAttribute("data-desc") || "Sin descripción";
      detalle.innerHTML = `<h3>${titulo}</h3><p>${desc}</p><small>${fecha}</small>`;
      detalle.style.display = "block";
    });
  });
});
