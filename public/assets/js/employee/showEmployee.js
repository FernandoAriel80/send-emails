import { useState } from "../hooks/hook.js";

const modalShow = document.getElementById("model_show_show_employee");
const closeShowModal = document.getElementById("close_show_modal");
const dataShowContainer = document.getElementById("show-employee-container");

// ---------- helpers modal ----------
const [employee, setEmployee] = useState(null);
const tableData = document.getElementById("table-data");

tableData.addEventListener("click", (e) => {
  const btn = e.target.closest(".btn-show");
  if (!btn) return;
  const user = JSON.parse(btn.dataset.user);
  if (user) {
    setEmployee(user);
    modalShow.showModal();
  }

  renderUser();
});

// Cerrar modal
closeShowModal.addEventListener("click", () => {
  modalShow.close();
});

modalShow.addEventListener("click", (e) => {
  if (e.target === modalShow) {
    modalShow.close();
  }
});

const escapeHtml = (str) =>
  String(str ?? "").replace(
    /[&<>"']/g,
    (c) =>
      ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;",
      })[c],
  );

const renderUser = () => {
  const u = employee.value;
  const roleConfig = {
    admin: { label: "Administrador", class: "badge--ok" },
    owner: { label: "Propietario", class: "badge--info" },
    employee: { label: "Empleado", class: "badge--warn" },
  };
  const cfg = roleConfig[u.role] ?? {
    label: u.role ?? "—",
    class: "badge--warn",
  };

  dataShowContainer.innerHTML = `
            <div class="modal__data-grid">
                <div class="modal__data-item">
                    <span class="modal__data-label">Nombre</span>
                    <span class="modal__data-value">${escapeHtml(u.name)}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Email</span>
                    <span class="modal__data-value">${escapeHtml(u.email)}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Rol</span>
                    <span class="modal__data-value">
                        <span class="badge ${cfg.class}">
                            ${cfg.label}
                        </span>
                    </span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Estado</span>
                    <span class="modal__data-value">
                        <span class="badge ${u.active == 1 ? "badge--ok" : "badge--warn"}">
                            ${u.active == 1 ? "Activo" : "Inactivo"}
                        </span>
                    </span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">ID</span>
                    <span class="modal__data-value">${escapeHtml(u.id)}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Creado</span>
                    <span class="modal__data-value">${escapeHtml(u.created_at)}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Ultima Conección</span>
                    <span class="modal__data-value">${escapeHtml(u.last_login_at !== null ? u.last_login_at : "Sin registro")}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Borrado</span>
                    <span class="modal__data-value">${escapeHtml(u.deleted_at !== null ? u.deleted_at : "Sin registro")}</span>
                </div>
            </div>
        `;
};
