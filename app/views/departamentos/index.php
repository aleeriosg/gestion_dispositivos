<!--Vista para listar los departamentos existentes y crear uno nuevo-->

<div class="contenedor">
    <div class="card-header">
        <h1>Gestión de Departamentos</h1>
    </div>
    <div class="management-grid">
        <div class="card-contenido">
            <div class="table-container">
                <h2>Departamentos Existentes</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre del Departamento</th>
                            <th>Ubicación</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($departamentos->num_rows > 0): ?>
                            <?php while ($depto = $departamentos-> fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php echo $depto ['idDpto'];?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($depto ['NombreDpto']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($depto ['ubicacion']); ?>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn-icon">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <div class="dropdown-content">
                                            <form method="POST" action="" class="dropdown-form-action" onsubmit="return confirm('¿Está seguro de que desea eliminar este departamento? Esta acción no se puede deshacer.');">
                                                    <button type="submit" class="danger">
                                                        <i class="fas fa-trash"></i> Eliminar
                                                    </button>
                                                </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" style="text-align: center;">No hay departamentos registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>


                <!--FORMULARIO DE NUEVO DEPARTAMENTO-->
        <div class="card-contenido">
            <?php if (!empty($message)): ?>
                <div class="alert alert-danger">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errores)): ?>
                <div class="error-list">
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>           
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo BASE_URL; ?>departamentos">
                <h2>Añadir Nuevo Departamento</h2>
                <div class="form-group">
                    <label for="NombreDpto">Nombre del Departamento:</label>
                    <input type="text" id="NombreDepartamento" name="NombreDepartamento" class="form-control" placeholder="Ej: Recursos Humanos (RR.HH.)" required>
                </div>
                <div class="form-group">
                    <label for="ubicacion">Ubicación</label>
                    <select id="ubicacion" name="ubicacion" class="form-control" required>
                        <option value="">-- Seleccione una ubicación --</option>
                        <option value="Torre Empresarial">Torre Empresarial</option>
                        <option value="Torre Promotora">Torre Promotora</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar Departamento</button>
                </div>
            </form>

        </div>
    </div>
</div>
