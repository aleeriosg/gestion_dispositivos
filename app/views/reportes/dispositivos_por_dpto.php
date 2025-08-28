<div class="contenedor">
    <div class="card-header">
        <h1>Inventario de Dispositivos</h1>
    </div>
    <div class="card-contenido">
        <div class="table-container">

            <h2>Departamento: <?php echo htmlspecialchars($info_dpto['NombreDpto'] ?? 'N/A'); ?></h2>
            
            <br>
            <div>
                <a href="<?php echo BASE_URL; ?>reportes/pdf/dispositivos-por-departamento?idDepartamento=<?php echo urlencode($_GET['idDepartamento'] ?? ''); ?>" 
                    class="btn-dashboard" target="_blank">Descargar PDF
                </a>
                <br>
            </div>
            <br>

            <table class="table">
                <thead><tr><th>Tipo de Equipo</th><th>Nombre (Modelo)</th><th>Etiqueta</th><th>Serial</th></tr></thead>
                <tbody>
                    <?php if (!empty($resultados)): 
                        $currentType = '';
                        foreach ($resultados as $row): 
                            if ($currentType != $row['NombreTipo']) {
                                echo '<tr><td colspan="4" class="report-group-header"><strong>' . htmlspecialchars($row['NombreTipo']) . '</strong></td></tr>';
                                $currentType = $row['NombreTipo'];
                            }
                        ?>
                        <tr>
                            <td></td>
                            <td><?php echo htmlspecialchars($row['NombreEquipo']); ?></td>
                            <td><?php echo htmlspecialchars($row['etiqueta_inventario']); ?></td>
                            <td><?php echo htmlspecialchars($row['SerialEquipo']); ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="4" style="text-align: center;">No hay dispositivos registrados en este departamento.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>