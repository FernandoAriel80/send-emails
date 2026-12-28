function showMessage(texto, tipo = "success", duracion = 3000) {
  const container = document.getElementById("toast-container");
  if (!container) return;

  // Iconos por tipo (opcional, puedes quitarlos)
  const icons = {
    success: "✔",
    error: "✖",
    info: "ℹ",
    warning: "⚠",
  };

  const toast = document.createElement("div");
  toast.className = `toast toast--${tipo}`;

  toast.innerHTML = `
    <span class="toast__icon">${icons[tipo] || ""}</span>
    <span class="toast__text">${texto}</span>
    <button class="toast__close" aria-label="Cerrar">&times;</button>
  `;

  // Cerrar manualmente
  toast
    .querySelector(".toast__close")
    .addEventListener("click", () => closeToast(toast));

  container.appendChild(toast);

  // Autocierre
  const timer = setTimeout(() => closeToast(toast), duracion);

  // Pausar al pasar el mouse (detalle lindo)
  toast.addEventListener("mouseenter", () => clearTimeout(timer));
  toast.addEventListener("mouseleave", () =>
    setTimeout(() => closeToast(toast), 1000),
  );
}

function closeToast(toast) {
  if (!toast || toast.classList.contains("toast--out")) return;
  toast.classList.add("toast--out");
  toast.addEventListener("animationend", () => toast.remove(), { once: true });
  // Fallback por si la animación no dispara
  setTimeout(() => toast.remove(), 400);
}

window.showMessage = showMessage;
