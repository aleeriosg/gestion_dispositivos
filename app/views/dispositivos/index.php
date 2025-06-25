<!-- Este archivo solo contiene el HTML para la sección de filtros y la tabla -->

<div class="contenedor">
    <div class="card">
        <form method="GET" action="<?php echo BASE_URL; ?>dispositivos">
            <h1>Gestión de Dispositivos</h1>
            <div class="form-group-tres">
                <div class="third-width">
                    <label for="busqueda">Buscar por nombre o número de serial</label>
                    <input type="text" id="busqueda" name="busqueda" class="form-control" placeholder="Ej: PC-CONT-01 o XJ45KDE" value="<?php echo htmlspecialchars($busqueda_actual ?? ''); ?>">
                </div>
                <div class="third-width">
                    <label for="departamento">Filtrar por Departamento</label>
                    <select id="departamento" name="departamento" class="form-control">
                        <option value="">-- Todos --</option>
                        <?php while($depto = $deptos->fetch_assoc()): ?>
                            <option value="<?php echo $depto['idDpto']; ?>" <?php echo ($depto_actual == $depto['idDpto']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($depto['NombreDpto']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="third-width">
                    <label for="tipo">Filtrar por Tipo de Equipo</label>
                    <select id="tipo" name="tipo" class="form-control">
                        <option value="">-- Todos --</option>
                        <?php while($tipo_item = $tipos->fetch_assoc()): ?>
                            <option value="<?php echo $tipo_item['idTipo']; ?>" <?php echo ($tipo_actual == $tipo_item['idTipo']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($tipo_item['NombreTipo']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="<?php echo BASE_URL; ?>dispositivos" class="btn btn-secondary">Limpiar Filtros</a>
            </div>
        </form>
    </div>

    <div class="card-content">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre (Modelo)</th>
                        <th>Etiqueta (Apodo)</th>
                        <th>N° Serial</th>
                        <th>Tipo</th>
                        <th>Departamento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado_dispositivos->num_rows > 0): ?>
                        <?php while ($dispositivo = $resultado_dispositivos->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($dispositivo['NombreEquipo']); ?></td>
                            <td><?php echo htmlspecialchars($dispositivo['etiqueta_inventario']); ?></td>
                            <td><?php echo htmlspecialchars($dispositivo['SerialEquipo']); ?></td>
                            <td><?php echo htmlspecialchars($dispositivo['tipo']); ?></td>
                            <td><?php echo htmlspecialchars($dispositivo['departamento']); ?></td>
                            <!--<td>
                                badge de color según el estado 
                                /* <?php 
                                    $estado = htmlspecialchars($dispositivo['estado']);
                                    $clase_badge = 'badge-success'; // Por defecto
                                    if ($estado === 'En mantenimiento') {
                                        $clase_badge = 'badge-warning';
                                    } elseif ($estado === 'De baja') {
                                        $clase_badge = 'badge-danger';
                                    }
                                ?>*/
                                <span class="badge <?php echo $clase_badge; ?>"><?php echo $estado; ?></span>
                            </td>-->

                                    
                            <td class="action-links">
                                <!-- Enlaces a futuras funcionalidades -->
                                <a href="#">Editar</a> 
                                <a href="#">Mantenimiento</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No se encontraron dispositivos que coincidan con los filtros.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>