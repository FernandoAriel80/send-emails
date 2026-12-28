<dialog class="employee-modal" id="model_show_update_employee">

    <div class="employee-modal__content">

        <header class="employee-modal__header">
            <div>
                <span class="employee-modal__eyebrow">GESTIÓN DE USUARIOS</span>
                <h2>Actualizar empleado</h2>
                <p>Modificá la información del empleado seleccionado.</p>
            </div>
            <button type="button" class="employee-modal__close" id="close_update_modal" aria-label="Cerrar">
                &times;
            </button>
        </header>

        <form id="update_employee_form" novalidate>

            <div class="employee-modal__body">

                <div class="update-input-container">
                    <label for="update_name">Nombre completo <span class="required">*</span></label>
                    <input id="update_name" type="text" placeholder="Ej: Juan Pérez" autocomplete="name" required
                        maxlength="150">
                </div>

                <div class="update-input-container">
                    <label for="update_email">Correo electrónico <span class="required">*</span></label>
                    <input id="update_email" type="email" placeholder="usuario@empresa.com" autocomplete="email"
                        required maxlength="150">
                </div>

                <div class="employee-modal__grid">

                    <div class="update-input-container">
                        <label for="update_role">Rol <span class="required">*</span></label>
                        <select id="update_role" required>
                            <option value="">Seleccionar rol</option>
                            <option value="owner">Propietario</option>
                            <option value="admin">Administrador</option>
                            <option value="employee">Empleado</option>
                        </select>
                    </div>

                    <div class="update-input-container">
                        <label for="update_active">Estado</label>
                        <select id="update_active">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>

                </div>

                <div class="employee-modal__notice">
                    <span>i</span>
                    <p>Los cambios se guardarán en la información del empleado. Al guardarse la información, el empleado
                        tendrá que volver a iniciar sesión.</p>
                </div>

            </div>

            <footer class="employee-modal__footer">
                <button type="button" class="btn btn--secondary" id="cancel_update_modal">
                    Cancelar
                </button>
                <button type="submit" class="btn btn--primary">
                    Guardar cambios
                </button>
            </footer>
        </form>

        <!-- ===== OPCIONES AVANZADAS (colapsable) ===== -->
        <section class="employee-modal__advanced">
            <button type="button" class="employee-modal__advanced-toggle" id="toggle_advanced" aria-expanded="false"
                aria-controls="advanced_panel">
                <span class="employee-modal__advanced-chevron" aria-hidden="true">▸</span>
                Opciones avanzadas
            </button>

            <div class="employee-modal__advanced-panel" id="advanced_panel" hidden>

                <!-- ----- Actualizar contraseña ----- -->
                <div class="employee-modal__section" aria-labelledby="password_section_title">
                    <header class="employee-modal__section-header">
                        <h3 id="password_section_title">Actualizar contraseña</h3>
                        <p>Asigná una nueva contraseña al empleado. Se le pedirá volver a iniciar sesión.</p>
                    </header>

                    <form id="update_password_form" novalidate>
                        <div class="employee-modal__body employee-modal__body--compact">
                            <div class="update-input-container">
                                <label for="update_password">Nueva contraseña <span class="required">*</span></label>
                                <input id="update_password" type="password" placeholder="Mínimo 8 caracteres"
                                    autocomplete="new-password" required minlength="8" maxlength="100">
                            </div>

                            <div class="update-input-container">
                                <label for="update_password_confirm">Confirmar contraseña <span
                                        class="required">*</span></label>
                                <input id="update_password_confirm" type="password" placeholder="Repetí la contraseña"
                                    autocomplete="new-password" required minlength="8" maxlength="100">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="show_password">
                                <input type="checkbox" id="show_password"> Mostrar contraseñas
                            </label>
                        </div>
                        <footer class="employee-modal__footer">
                            <button type="submit" class="btn btn--primary">
                                Actualizar contraseña
                            </button>
                        </footer>
                    </form>
                </div>

                <!-- ----- Eliminar empleado ----- -->
                <div class="employee-modal__section employee-modal__section--danger"
                    aria-labelledby="delete_section_title">
                    <header class="employee-modal__section-header">
                        <h3 id="delete_section_title">Eliminar empleado</h3>
                        <p>Esta acción es permanente y no se puede deshacer.</p>
                    </header>

                    <footer class="employee-modal__footer">
                        <button type="button" class="btn btn--danger" id="open_delete_modal">
                            Eliminar empleado
                        </button>
                    </footer>
                </div>

            </div>
        </section>

    </div>
</dialog>

<!-- ===== MODAL DE CONFIRMACIÓN DE ELIMINACIÓN (hermano del modal de update) ===== -->
<dialog class="employee-modal employee-modal--confirm" id="confirm_delete_modal">
    <div class="employee-modal__content">
        <header class="employee-modal__header">
            <div>
                <span class="employee-modal__eyebrow">CONFIRMACIÓN</span>
                <h2>¿Eliminar empleado?</h2>
                <p id="delete_confirm_message">Esta acción eliminará permanentemente al empleado.</p>
            </div>
            <button type="button" class="employee-modal__close" id="close_delete_modal" aria-label="Cerrar">
                &times;
            </button>
        </header>

        <footer class="employee-modal__footer">
            <button type="button" class="btn btn--secondary" id="cancel_delete_modal">
                Cancelar
            </button>
            <button type="button" class="btn btn--danger" id="confirm_delete_button">
                Sí, eliminar
            </button>
        </footer>
    </div>
</dialog>