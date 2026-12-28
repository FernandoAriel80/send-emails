import { createEmployee } from "../services/employeeService.js";

const modalCreate = document.getElementById("model_show_create_employee");
const openCreateModal = document.getElementById("open_create_modal");
const closeCreateModal = document.getElementById("close_create_modal");
const cancelCreateModal = document.getElementById("cancel_create_modal");
const createForm = document.getElementById("create_employee_form");

const createName = document.getElementById("create_name");
const createEmail = document.getElementById("create_email");
const createRole = document.getElementById("create_role");
const createActive = document.getElementById("create_active");
const createPassword = document.getElementById("create_password");
const createPasswordConfirmation = document.getElementById(
  "create_password_confirmation",
);

// Abrir modal
openCreateModal.addEventListener("click", () => {
  modalCreate.showModal();
});

// Cerrar modal
closeCreateModal.addEventListener("click", () => {
  modalCreate.close();
});

cancelCreateModal.addEventListener("click", () => {
  modalCreate.close();
});

modalCreate.addEventListener("click", (e) => {
  if (e.target === modalCreate) {
    modalCreate.close();
  }
});

// Validación
function validatorCreate() {
  let ok = true;

  const fields = [
    [createName, "El nombre es requerido"],
    [createEmail, "El correo electrónico es requerido"],
    [createRole, "Seleccioná un rol"],
    [createPassword, "La contraseña es requerida"],
    [createPasswordConfirmation, "Confirmá la contraseña"],
  ];

  fields.forEach(([input, message]) => {
    if (input.value.trim() === "") {
      showErrorCreate(input, message);
      ok = false;
    } else {
      cleanErrorCreate(input);
    }
  });

  if (createEmail.value.trim() !== "" && !createEmail.validity.valid) {
    showErrorCreate(createEmail, "Ingresá un correo electrónico válido");
    ok = false;
  }

  if (createPassword.value.length > 0 && createPassword.value.length < 8) {
    showErrorCreate(
      createPassword,
      "La contraseña debe tener al menos 8 caracteres",
    );
    ok = false;
  }

  if (
    createPasswordConfirmation.value !== "" &&
    createPassword.value !== createPasswordConfirmation.value
  ) {
    showErrorCreate(createPasswordConfirmation, "Las contraseñas no coinciden");
    ok = false;
  }

  if (!ok) {
    const firstError = createForm.querySelector(".error-input");
    const input = firstError?.parentElement.querySelector("input, select");
    input?.focus();
  }

  return ok;
}

function showErrorCreate(input, message) {
  const parent = input.closest(".create-input-container");

  const existing = parent.querySelector(".error-input");
  if (existing) existing.remove();

  const span = document.createElement("span");
  span.classList.add("error-input");
  span.textContent = message;

  parent.appendChild(span);
}

function cleanErrorCreate(input) {
  const parent = input.closest(".create-input-container");
  const span = parent.querySelector(".error-input");

  if (span) span.remove();
}

createForm.addEventListener("submit", (e) => {
  e.preventDefault();

  if (!validatorCreate()) return;

  const data = {
    name: createName.value.trim(),
    email: createEmail.value.trim(),
    role: createRole.value,
    active: createActive.value,
    password: createPassword.value,
    password_confirmed: createPasswordConfirmation.value,
  };

  postEmployee(data);
  createForm.reset();
  modalCreate.close();
});

const postEmployee = async (data) => {
  try {
    const response = await createEmployee(data);
    if (response?.message !== undefined) {
      window.showMessage(response.message, "success");
      window.loadEmployeesView();
    }
    return response;
  } catch (error) {
    if (error.status === 422) {
      const fieldErrors = error.errors.errors;
      const oldData = error.errors.old;
      window.showMessage(error.errors.message, "error");
    }

    if (error.status === 400) {
      window.showMessage(error.errors.message, "error");
    }
  }
};
