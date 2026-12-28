<button type="button" class="btn btn--primary" id="open_create_modal">
    + Nuevo empleado
</button>

<dialog class="employee-modal" id="model_show_create_employee">

    <div class="employee-modal__content">

        <header class="employee-modal__header">
            <div>
                <span class="employee-modal__eyebrow">GESTIÓN DE USUARIOS</span>
                <h2>Crear empleado</h2>
                <p>Completá los datos para registrar un nuevo empleado.</p>
            </div>
            <button type="button" class="employee-modal__close" id="close_create_modal" aria-label="Cerrar">
                &times;
            </button>
        </header>

        <form id="create_employee_form" novalidate>

            <div class="employee-modal__body">

                <div class="create-input-container">
                    <label for="create_name">Nombre completo <span class="required">*</span></label>
                    <input id="create_name" type="text" placeholder="Ej: Juan Pérez" autocomplete="name" required
                        maxlength="150">
                </div>

                <div class="create-input-container">
                    <label for="create_email">Correo electrónico <span class="required">*</span></label>
                    <input id="create_email" type="email" placeholder="usuario@empresa.com" autocomplete="email"
                        required maxlength="150">
                </div>

                <div class="employee-modal__grid">

                    <div class="create-input-container">
                        <label for="create_role">Rol <span class="required">*</span></label>
                        <select id="create_role" required>
                            <option value="">Seleccionar rol</option>
                            <option value="admin">Administrador</option>
                            <option value="employee">Empleado</option>
                        </select>
                    </div>

                    <div class="create-input-container">
                        <label for="create_active">Estado</label>
                        <select id="create_active">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>

                </div>

                <div class="create-input-container">
                    <label for="create_password">Contraseña <span class="required">*</span></label>
                    <input id="create_password" type="password" placeholder="Mínimo 8 caracteres"
                        autocomplete="new-password" required minlength="8">
                </div>

                <div class="create-input-container">
                    <label for="create_password_confirmation">
                        Confirmar contraseña <span class="required">*</span>
                    </label>
                    <input id="create_password_confirmation" type="password" placeholder="Repetí la contraseña"
                        autocomplete="new-password" required minlength="8">
                </div>
                <div class="form-group">
                    <label for="show_password">
                        <input type="checkbox" id="show_password"> Mostrar contraseñas
                    </label>
                </div>

                <div class="employee-modal__notice">
                    <span>i</span>
                    <p>Las fechas de creación y actualización se generan automáticamente.</p>
                </div>

            </div>

            <footer class="employee-modal__footer">
                <button type="button" class="btn btn--secondary" id="cancel_create_modal">
                    Cancelar
                </button>
                <button type="submit" class="btn btn--primary">
                    Crear empleado
                </button>
            </footer>

        </form>
    </div>
</dialog>