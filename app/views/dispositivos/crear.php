<!--
    Esta vista espera que el controlador le proporcione las siguientes variables:
    - $deptos: Un resultado de consulta con la lista de departamentos.
    - $tipos: Un resultado de consulta con la lista de tipos de dispositivo.
    - $mensaje (opcional): Un mensaje de error o éxito.
    - $errores (opcional): Un array con los errores de validación.
-->
<div class="contenedor">
    <div class="card">
        <form method="POST" action="<?php echo BASE_URL; ?>dispositivos/crear" class="formulario">
            <h1>Añadir Nuevo Dispositivo</h1>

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

            <div class="form-group">
                <label for="NombreEquipo">Nombre del Dispositivo (Modelo)</label>
                <input type="text" id="NombreEquipo" name="NombreEquipo" class="form-control" required placeholder="Ej: CPU HP Pro Desk">
            </div>
            
            <div class="form-group">
                <label for="etiqueta_inventario">Etiqueta del Dispositivo (Apodo)</label>
                <input type="text" id="etiqueta_inventario" name="etiqueta_inventario" class="form-control" required placeholder="Ej: PC-CONT-02">
            </div>

            
            <div class="form-group">
                <label for="SerialEquipo">Número de Serie</label>
                <input type="text" id="SerialEquipo" name="SerialEquipo" class="form-control" placeholder="Opcional pero recomendado">
            </div>

            <div class="form-group-medio">
                <div class="half-width">
                    <label for="idTipo">Tipo de Dispositivo</label>
                    <select id="idTipo" name="idTipo" class="form-control" required>
                        <option value="">-- Seleccione un tipo --</option>
                        <?php foreach($tipos as $tipo_item): ?>
                            <option value="<?php echo $tipo_item['idTipo']; ?>" data-req-toner="<?php echo $tipo_item['ReqToner']; ?>"><?php echo htmlspecialchars($tipo_item['NombreTipo']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="half-width">
                    <label for="idDpto">Departamento</label>
                    <select id="idDpto" name="idDpto" class="form-control" required>
                        <option value="">-- Seleccione un departamento --</option>
                        <?php foreach($deptos as $depto): ?>
                            <option value="<?php echo $depto['idDpto']; ?>"><?php echo htmlspecialchars($depto['NombreDpto']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group" id="toner-group" style="display: none;">
                <label for="toner_compatible">Tóner Compatible</label>
                <select id="toner_compatible" name="toner_compatible" class="form-control">
                    <option value="">-- Seleccione un modelo de tóner --</option>
                    <?php foreach($toners as $toner_item): ?>
                            <option value="<?php echo $toner_item['idToner']; ?>"><?php echo htmlspecialchars($toner_item['modeloToner']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar Dispositivo</button>
                <a href="<?php echo BASE_URL; ?>dispositivos" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tipoSelect = document.getElementById('idTipo');
    const tonerGroup = document.getElementById('toner-group');
    

    tipoSelect.addEventListener('change', function() {
        // Obtenemos la opción seleccionada actualmente
        const selectedOption = this.options[this.selectedIndex];
        
        // Leemos el valor de nuestro atributo personalizado 'data-req-toner'
        const requiereToner = selectedOption.dataset.reqToner;
        
        // Comprobamos si el valor es '1'
        if (requiereToner === '1') {
            // Si requiere tóner, mostramos el campo del tóner
            tonerGroup.style.display = 'block';
        } else {
            // Si no, lo ocultamos
            tonerGroup.style.display = 'none';
        }
    });
});
</script>


<!-- Estilos opcionales para los mensajes de error -->
<style>
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 4px;
        color: #fff;
    }
    .alert-danger {
        background-color: #e74c3c;
    }
    .error-list ul {
        list-style-type: square;
        color: #e74c3c;
    }
</style>