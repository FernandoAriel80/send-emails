import {
  updateEmployee,
  deleteEmployee,
  updateEmployeePassword,
} from "../services/employeeService.js";

const modalUpdate = document.getElementById("model_show_update_employee");
const closeUpdateModal = document.getElementById("close_update_modal");
const cancelUpdateModal = document.getElementById("cancel_update_modal");
const updateForm = document.getElementById("update_employee_form");

const updateName = document.getElementById("update_name");
const updateEmail = document.getElementById("update_email");
const updateRole = document.getElementById("update_role");
const updateActive = document.getElementById("update_active");

const tableData = document.getElementById("table-data");

let idEmployee = null;

/* ===================== Abrir modal con datos ===================== */
tableData.addEventListener("click", (e) => {
  const btn = e.target.closest(".btn-edit");
  if (!btn) return;

  const user = JSON.parse(btn.dataset.user);
  if (user) {
    idEmployee = user.id;
    updateName.value = user.name;
    updateEmail.value = user.email;
    updateRole.value = user.role;
    updateActive.value = user.active;
  }
  modalUpdate.showModal();
});

/* ===================== Cerrar modal de update ===================== */
function resetAdvancedState() {
  const toggle = document.getElementById("toggle_advanced");
  const panel = document.getElementById("advanced_panel");
  toggle.setAttribute("aria-expanded", "false");
  panel.hidden = true;

  // Limpiar form de contraseña
  const pwdForm = document.getElementById("update_password_form");
  pwdForm.reset();
  cleanErrorUpdate(document.getElementById("update_password"));
  cleanErrorUpdate(document.getElementById("update_password_confirm"));
}

closeUpdateModal.addEventListener("click", () => {
  modalUpdate.close();
  resetAdvancedState();
});

cancelUpdateModal.addEventListener("click", () => {
  modalUpdate.close();
  resetAdvancedState();
});

modalUpdate.addEventListener("click", (e) => {
  if (e.target === modalUpdate) {
    modalUpdate.close();
    resetAdvancedState();
  }
});

/* ===================== Validación form principal ===================== */
function validatorUpdate() {
  let ok = true;

  const fields = [
    [updateName, "El nombre es requerido"],
    [updateEmail, "El correo electrónico es requerido"],
    [updateRole, "Seleccioná un rol"],
  ];

  fields.forEach(([input, message]) => {
    if (input.value.trim() === "") {
      showErrorUpdate(input, message);
      ok = false;
    } else {
      cleanErrorUpdate(input);
    }
  });

  if (updateEmail.value.trim() !== "" && !updateEmail.validity.valid) {
    showErrorUpdate(updateEmail, "Ingresá un correo electrónico válido");
    ok = false;
  }

  if (!ok) {
    const firstError = updateForm.querySelector(".error-input");
    const input = firstError?.parentElement.querySelector("input, select");
    input?.focus();
  }

  return ok;
}

function showErrorUpdate(input, message) {
  const parent = input.closest(".update-input-container");
  const existing = parent.querySelector(".error-input");
  if (existing) existing.remove();

  const span = document.createElement("span");
  span.classList.add("error-input");
  span.textContent = message;
  parent.appendChild(span);
}

function cleanErrorUpdate(input) {
  if (!input) return;
  const parent = input.closest(".update-input-container");
  if (!parent) return;
  const span = parent.querySelector(".error-input");
  if (span) span.remove();
}

/* ===================== Submit form principal ===================== */
updateForm.addEventListener("submit", (e) => {
  e.preventDefault();

  if (!validatorUpdate()) return;

  const data = {
    name: updateName.value.trim(),
    email: updateEmail.value.trim(),
    role: updateRole.value,
    active: updateActive.value,
  };

  putEmployee(idEmployee, data);

  updateForm.reset();
  modalUpdate.close();
  resetAdvancedState();
});

const putEmployee = async (id, data) => {
  try {
    const response = await updateEmployee(id, data);
    if (response?.message !== undefined) {
      window.showMessage(response.message, "success");
      window.loadEmployeesView();
    }
    return response;
  } catch (error) {
    if (error.status === 422) {
      window.showMessage(error.errors.message, "error");
    }
    if (error.status === 400) {
      window.showMessage(error.errors.message, "error");
    }
  }
};

/* ===================== Toggle "Opciones avanzadas" ===================== */
const toggleAdvanced = document.getElementById("toggle_advanced");
const advancedPanel = document.getElementById("advanced_panel");

toggleAdvanced.addEventListener("click", () => {
  const isOpen = toggleAdvanced.getAttribute("aria-expanded") === "true";
  toggleAdvanced.setAttribute("aria-expanded", String(!isOpen));
  advancedPanel.hidden = isOpen;
});

/* ===================== Actualizar contraseña ===================== */
const updatePasswordForm = document.getElementById("update_password_form");
const updatePassword = document.getElementById("update_password");
const updatePasswordConfirm = document.getElementById(
  "update_password_confirm",
);

function validatorPassword() {
  let ok = true;

  cleanErrorUpdate(updatePassword);
  cleanErrorUpdate(updatePasswordConfirm);

  if (updatePassword.value.length < 8) {
    showErrorUpdate(
      updatePassword,
      "La contraseña debe tener al menos 8 caracteres",
    );
    ok = false;
  }

  if (updatePasswordConfirm.value !== updatePassword.value) {
    showErrorUpdate(updatePasswordConfirm, "Las contraseñas no coinciden");
    ok = false;
  }

  if (!ok) {
    const firstError = updatePasswordForm.querySelector(".error-input");
    const input = firstError?.parentElement.querySelector("input");
    input?.focus();
  }

  return ok;
}

document
  .getElementById("show_password")
  .addEventListener("change", function () {
    const type = this.checked ? "text" : "password";
    document.getElementById("update_password").type = type;
    document.getElementById("update_password_confirm").type = type;
    document.getElementById("create_password").type = type;
    document.getElementById("create_password_confirmation").type = type;
  });

updatePasswordForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  if (!validatorPassword()) return;

  try {
    // Ajustá el nombre de la función según tu service
    const response = await updateEmployeePassword(idEmployee, {
      password: updatePassword.value,
      password_confirmed: updatePasswordConfirm.value,
    });

    if (response?.message !== undefined) {
      window.showMessage(response.message, "success");
    }

    updatePasswordForm.reset();
  } catch (error) {
    if (error.status === 422 || error.status === 400) {
      window.showMessage(error.errors.message, "error");
    }
  }
});

/* ===================== Eliminar empleado ===================== */
const openDeleteModal = document.getElementById("open_delete_modal");
const confirmDeleteModal = document.getElementById("confirm_delete_modal");
const closeDeleteModal = document.getElementById("close_delete_modal");
const cancelDeleteModal = document.getElementById("cancel_delete_modal");
const confirmDeleteButton = document.getElementById("confirm_delete_button");
const deleteConfirmMessage = document.getElementById("delete_confirm_message");

openDeleteModal.addEventListener("click", () => {
  if (!idEmployee) return;

  const name = updateName.value.trim() || "este empleado";
  deleteConfirmMessage.textContent = `Esta acción eliminará permanentemente a "${name}". No se puede deshacer.`;
  confirmDeleteModal.showModal();
});

closeDeleteModal.addEventListener("click", () => confirmDeleteModal.close());
cancelDeleteModal.addEventListener("click", () => confirmDeleteModal.close());

confirmDeleteModal.addEventListener("click", (e) => {
  if (e.target === confirmDeleteModal) confirmDeleteModal.close();
});

confirmDeleteButton.addEventListener("click", async () => {
  if (!idEmployee) return;

  confirmDeleteButton.disabled = true;

  try {
    const response = await deleteEmployee(idEmployee);

    if (response?.message !== undefined) {
      window.showMessage(response.message, "success");
    }

    confirmDeleteModal.close();
    modalUpdate.close();
    resetAdvancedState();
    window.loadEmployeesView();
  } catch (error) {
    const msg = error?.errors?.message || "No se pudo eliminar el empleado";
    window.showMessage(msg, "error");
  } finally {
    confirmDeleteButton.disabled = false;
  }
});
