    <div class="contenedor">
        <div class="card-header">
            <h1>Reporte de Cambios de Tóner</h1>
        </div>
        <div class="card-contenido">
            
            <div class="table-container">
            
                <p class="mensaje-opcional"><strong>Periodo:</strong> Desde <?php echo date("d/m/Y", strtotime($fecha_inicio)); ?> Hasta 
                        <?php echo date("d/m/Y", strtotime($fecha_fin)); ?></p>

                <br>
                <div>
                    <a href="<?php echo BASE_URL; ?>reportes/pdf/toner-por-fecha?fecha_inicio=<?php echo urlencode($fecha_inicio); ?>
                            &fecha_fin=<?php echo urlencode($fecha_fin); ?>" 
                            class="btn-dashboard" target="_blank">Descargar PDF
                    </a>
                    <br>
                </div>
                <br>

                <table class="table">
                    <thead><tr><th>Fecha</th><th>Equipo</th><th>Departamento</th><th>Tóner</th></tr></thead>
                    <tbody>
                        <?php if (!empty($resultados)): foreach ($resultados as $row): ?>
                            <tr>
                                <td><?php echo date("d/m/Y", strtotime($row['fechaCambio'])); ?></td>
                                <td><?php echo htmlspecialchars($row['NombreEquipo']); ?></td>
                                <td><?php echo htmlspecialchars($row['NombreDpto']); ?></td>
                                <td><?php echo htmlspecialchars($row['modeloToner']); ?></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="4" style="text-align: center;">No se encontraron resultados para este periodo.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>