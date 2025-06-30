<!-- Vista para listar y crear Tipos de Equipo -->


<div class="contenedor">
    <div class="card-header">
        <h1>Gestión de Tipos de Dispositivos</h1>
    </div>
    <div class="management-grid">
        <!-- Columna para la lista de tipos existentes -->
        <div class="card-contenido">
            <div class="table-container">
                <h1>Tipos de Equipo Existentes</h1><br>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre del Tipo</th>
                            <th>¿Requiere Tóner?</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($tipos->num_rows > 0): ?>
                            <?php while ($tipo = $tipos->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $tipo['idTipo']; ?></td>
                                <td><?php echo htmlspecialchars($tipo['NombreTipo']); ?></td>
                                <td><?php echo $tipo['ReqToner'] == 1 ? 'Sí' : 'No'; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center;">No hay tipos de equipo registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Columna para el formulario de nuevo tipo de equipo -->
        <div class="card-contenido">
            <h1>Añadir Nuevo Tipo de Equipo</h1><br>

            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-danger"><?php echo $mensaje; ?></div>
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

            <form method="POST" action="<?php echo BASE_URL; ?>tipos-equipo">
                <div class="form-group">
                    <label for="NombreTipo">Nombre del Tipo</label>
                    <input type="text" id="NombreTipo" name="NombreTipo" class="form-control" placeholder="Ej: Escáner" required>
                </div>
                <div class="form-group-checkbox">
                    <input type="checkbox" id="ReqToner" name="ReqToner">
                    <label for="ReqToner">Este tipo de equipo requiere tóner</label>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar Tipo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Estilos para el layout y el checkbox -->
<style>
    .management-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }
    .form-group-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }
    .form-group-checkbox input[type="checkbox"] {
        width: auto;
    }
    @media (max-width: 992px) {
        .management-grid {
            grid-template-columns: 1fr;
        }
    }
</style>