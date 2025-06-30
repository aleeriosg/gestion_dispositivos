<div class="contenedor">

    <div class="card-header">
        <h1>Generar Reportes</h1>
    </div>
    <p class="descripcion">Seleccione un tipo de reporte y complete los filtros para generar la información.</p>

    <div class="report-forms-grid">

        <!-- Formulario 1: Toner por Fecha -->
        <div class="card-content">
            <h2>Reporte de Cambios de Tóner por Fecha</h2>
            <p class="mensaje-opcional">
                Seleccione un rango de fechas para el reporte
            </p>
            <form method="GET" action="<?php echo BASE_URL; ?>reportes/toner-por-fecha" target="_blank">
                <div class="form-group">
                    <label for="fecha_inicio1">Fecha de Inicio</label>
                    <input type="date" id="fecha_inicio1" name="fecha_inicio" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="fecha_fin1">Fecha de Fin</label>
                    <input type="date" id="fecha_fin1" name="fecha_fin" class="form-control" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Generar Reporte</button>
                </div>
            </form>
        </div>

        <!-- Formulario 2: Historial por Impresora -->
        <div class="card-content">
            <h2>Reporte de Historial por Impresora</h2>
            <form method="GET" action="<?php echo BASE_URL; ?>reportes/historial-impresora" target="_blank">
                <div class="form-group">
                    <label for="idImpresora">Seleccionar Impresora</label>
                    <select id="idImpresora" name="idImpresora" class="form-control" required>
                        <option value="">-- Elija una impresora --</option>
                        <?php foreach($impresoras as $impresora): ?>
                            <option value="<?php echo $impresora['idEquipo']; ?>"><?php echo htmlspecialchars($impresora['NombreEquipo']); ?> - <?php echo htmlspecialchars($impresora['etiqueta_inventario']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p class="mensaje-opcional">Opcional: puede filtrar por un rango de fechas.</p>
                <div class="form-group-medio">
                    <div class="half-width"><label for="fecha_inicio2">Desde</label><input type="date" id="fecha_inicio2" name="fecha_inicio" class="form-control"></div>
                    <div class="half-width"><label for="fecha_fin2">Hasta</label><input type="date" id="fecha_fin2" name="fecha_fin" class="form-control"></div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Generar Reporte</button>
                </div>
            </form>
        </div>

        <!-- Formulario 3: Dispositivos por Departamento -->
        <div class="card-content">
            <h2>Reporte de Dispositivos por Departamento</h2>
            <form method="GET" action="<?php echo BASE_URL; ?>reportes/dispositivos-por-departamento" target="_blank">
                <div class="form-group">
                    <label for="idDepartamento">Seleccionar Departamento</label>
                    <select id="idDepartamento" name="idDepartamento" class="form-control" required>
                        <option value="">-- Elija un departamento --</option>
                        <?php foreach($departamentos as $depto): ?>
                            <option value="<?php echo $depto['idDpto']; ?>"><?php echo htmlspecialchars($depto['NombreDpto']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Generar Reporte</button>
                </div>
            </form>
        </div>
    </div>
</div>
