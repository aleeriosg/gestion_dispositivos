<!-- Vista para listar y crear tóners -->
<div class="contenedor">
    <div class="card-header">
        <h1>Modelos de Tóner Existentes</h1>
    </div>

    <div class="management-grid">
        <!-- Columna para la lista de tóners existentes -->
        <div class="card-contenido">
            <div class="table-container">
                <h1>Tipos de  Toner Existentes</h1><br>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Modelo</th>
                            <th>Código Compatible</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($toners->num_rows > 0): ?>
                            <?php while ($toner = $toners->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $toner['idToner']; ?></td>
                                <td><?php echo htmlspecialchars($toner['modeloToner']); ?></td>
                                <td><?php echo htmlspecialchars($toner['codigoCompatible']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center;">No hay modelos de tóner registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Columna para el formulario de nuevo tóner -->
        <div class="card-contenido">
            <h1>Añadir Nuevo Tóner</h1><br>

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

            <form method="POST" action="<?php echo BASE_URL; ?>toners">
                <div class="form-group">
                    <label for="modeloToner">Modelo del Tóner</label>
                    <input type="text" id="modeloToner" name="modeloToner" class="form-control" placeholder="Ej: HP 105A" required>
                </div>
                <div class="form-group">
                    <label for="codigoCompatible">Código Compatible (Opcional)</label>
                    <input type="text" id="codigoCompatible" name="codigoCompatible" class="form-control" placeholder="Ej: W1105A">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar Tóner</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Reutilizamos el estilo del layout de dos columnas -->
<style>
    .management-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }
    @media (max-width: 992px) {
        .management-grid {
            grid-template-columns: 1fr;
        }
    }
</style>