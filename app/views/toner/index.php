<!-- Vista para el historial de cambios de tóner -->
<div class="contenedor"> 
    <div class="card">
        <div class="card-header">
            <h1>Historial de Cambios de Tóner</h1>
            <a href="<?php echo BASE_URL; ?>cambio-toner/crear" class="btn btn-secondary">Registrar Nuevo Cambio</a>
        </div>

        <!-- FILTROS -->
        <form method="GET" action="<?php echo BASE_URL; ?>cambio-toner" class="formulario">
            <div class="form-group-medio">
                <div class="half-width">
                    <label for="busqueda">Buscar por Equipo</label>
                    <input type="text" id="busqueda" name="busqueda" class="form-control" placeholder="Nombre del equipo..." value="<?php echo htmlspecialchars($busqueda_actual ?? ''); ?>">
                </div>
                <div class="half-width">
                    <label for="departamento">Departamento</label>
                    <select id="departamento" name="departamento" class="form-control">
                        <option value="">-- Todos --</option>
                        <?php while($depto = $deptos->fetch_assoc()): ?>
                            <option value="<?php echo $depto['idDpto']; ?>" <?php echo ($depto_actual == $depto['idDpto']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($depto['NombreDpto']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="form-group-medio">
                <div class="half-width">
                    <label for="fecha_inicio">Desde</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="<?php echo htmlspecialchars($fecha_inicio_actual ?? ''); ?>">
                </div>
                <div class="half-width">
                    <label for="fecha_fin">Hasta</label>
                    <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" value="<?php echo htmlspecialchars($fecha_fin_actual ?? ''); ?>">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="<?php echo BASE_URL; ?>cambio-toner" class="btn btn-secondary">Limpiar Filtros</a>
            </div>
        </form>
    </div>


    <div class="card-content">
        <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fecha del Cambio</th>
                            <th>Impresora</th>
                            <th>Departamento</th>
                            <th>Modelo de Tóner</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($historial_toner->num_rows > 0): ?>
                            <?php while ($registro = $historial_toner->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date("d/m/Y", strtotime($registro['fechaCambio'])); ?></td>
                                <td><?php echo htmlspecialchars($registro['NombreEquipo']); ?></td>
                                <td><?php echo htmlspecialchars($registro['NombreDpto']); ?></td>
                                <td><?php echo htmlspecialchars($registro['modeloToner']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">No hay registros de cambios de tóner todavía.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
        </div>
    </div>
</div>
