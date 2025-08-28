<div class="contenedor">
    <div class="card-header">
        <h1>Historial de Cambios de Tóner</h1>
    </div>
    <div class="card-contenido">
        <div class="table-container">

            <h2 class="mensaje-opcional">Para la Impresora: <?php echo htmlspecialchars($info_impresora['NombreEquipo'] ?? 'N/A'); ?> (<?php echo htmlspecialchars($info_impresora['etiqueta_inventario'] ?? ''); ?>)</h2>
            
            <br>
            <div>
                <a href="<?php echo BASE_URL; ?>reportes/pdf/historial-impresora?idImpresora=<?php echo urlencode($_GET['idImpresora'] ?? ''); ?>&fecha_inicio=<?php echo urlencode($_GET['fecha_inicio'] ?? ''); ?>&fecha_fin=<?php echo urlencode($_GET['fecha_fin'] ?? ''); ?>" 
                    class="btn-dashboard" target="_blank">Descargar PDF
                </a>
                <br>
            </div>
            <br>

            <table class="table">
                <thead><tr><th>Fecha del Cambio</th><th>Modelo de Tóner Utilizado</th></tr></thead>
                <tbody>
                    <?php if (!empty($resultados)): foreach ($resultados as $row): ?>
                        <tr>
                            <td><?php echo date("d/m/Y", strtotime($row['fechaCambio'])); ?></td>
                            <td><?php echo htmlspecialchars($row['modeloToner']); ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="2" style="text-align: center;">No se encontraron cambios para esta impresora.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>