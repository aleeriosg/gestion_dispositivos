<!-- Vista para el formulario de registro de cambio de tóner -->
<div class="contenedor">
    <div class="card">
        <form method="POST" action="<?php echo BASE_URL; ?>cambio-toner/crear" class="formulario">
            <h1>Registrar Cambio de Tóner</h1>

            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-danger"><?php echo $mensaje; ?></div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="idEquipo">Seleccionar Impresora</label> 
                <select id="selectImpresora" name="idEquipo" class="form-control" required>
                    <option value="">-- Elija una impresora --</option>
                    <?php while($impresora = $impresoras->fetch_assoc()): ?>
                        <option value="<?php echo $impresora['idEquipo']; ?>" data-id-toner="<?php echo $impresora['idTonerCompatible']?? ''; ?>">
                            <?php echo htmlspecialchars($impresora['NombreEquipo']); ?> 
                            - <?php echo htmlspecialchars($impresora['etiqueta_inventario']); ?> - (<?php echo htmlspecialchars($impresora['NombreDpto']); ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="idToner">Seleccionar Modelo de Tóner</label>
                <select id="selectToner" name="idToner" class="form-control" required>
                    <option value="">-- Elija un modelo de tóner --</option>
                    <?php while($toner = $toners->fetch_assoc()): ?>
                        <option value="<?php echo $toner['idToner']; ?>">
                            <?php echo htmlspecialchars($toner['modeloToner']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="fechaCambio">Fecha del Cambio</label>
                <input type="date" id="fechaCambio" name="fechaCambio" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar Registro</button>
                <a href="<?php echo BASE_URL; ?>cambio-toner" class="btn btn-secondary">Cancelar</a>
            </div>
            
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function(){

        //Obtenemos los elementos select por su ID
        const selectImpresora = document.getElementById('selectImpresora');
        const selectToner = document.getElementById('selectToner');

        selectImpresora.addEventListener('change', function() {
            //Obtenemos la opcion que el usuario ha seleccionado
            const opcionSeleccionada = this.options[this.selectedIndex];

            //Se lee el valor del atributo personalizado data-id-toner
            const idTonerCompatible = opcionSeleccionada.dataset.idToner;

            //Si se encuentra un id de toner compatible
            if (idTonerCompatible){
                //se usa para establecer el valor del desplegable de toners
                selectToner.value = idTonerCompatible;

            }else{
                selectToner.value = "";
            }
        });        
    });
</script>