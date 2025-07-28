// Retroceder a la sección 3
$("#btn-prev-4").click(function() {
    showSection(3);
});

// Función para cargar resumen
function loadSummary() {
    const accion = window.modoEdicion ? 'Edición de cargo' : 'Creación de nuevo cargo';
    
    let summaryHTML = `<tr>
            <th>Acción:</th>
            <td>${accion}</td>
        </tr>
    `;

    const tipo = $("#tipo_cargo").val();
    const responsable = $("#responsable option:selected").text();
    const descripcion = $("#descripcion").val();
    const prioridad = $("#prioridad").val();
    const tiempo = $("#tiempo").val();

    let tipoTexto = "";
    let nombre = "";

    // Obtener campos según modo
    const container = window.modoEdicion ? "#dynamic-fields-editar" : "#dynamic-fields-crear";
    
    if (tipo === "direccion") {
        tipoTexto = "Dirección";
        nombre = $(`${container} [name="nombre_direccion"]`).val();
        const area = $(`${container} [name="area_responsabilidad"]`).val();

        summaryHTML += `
                    <tr>
                        <th>Tipo de Cargo:</th>
                        <td>${tipoTexto}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>${nombre}</td>
                    </tr>
                    <tr>
                        <th>Área de Responsabilidad:</th>
                        <td>${area}</td>
                    </tr>
                `;
    } else if (tipo === "gerencia") {
        tipoTexto = "Gerencia";
        nombre = $(`${container} [name="nombre_gerencia"]`).val();
        const direccion = $(`${container} [name="direccion_asociada"] option:selected`).text();

        summaryHTML += `
                    <tr>
                        <th>Tipo de Cargo:</th>
                        <td>${tipoTexto}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>${nombre}</td>
                    </tr>
                    <tr>
                        <th>Dirección Asociada:</th>
                        <td>${direccion}</td>
                    </tr>
                `;
    } else if (tipo === "jefatura") {
        tipoTexto = "Jefatura";
        nombre = $(`${container} [name="nombre_jefatura"]`).val();
        const gerencia = $(`${container} [name="gerencia_asociada"] option:selected`).text();

        summaryHTML += `
                    <tr>
                        <th>Tipo de Cargo:</th>
                        <td>${tipoTexto}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>${nombre}</td>
                    </tr>
                    <tr>
                        <th>Gerencia Asociada:</th>
                        <td>${gerencia}</td>
                    </tr>
                `;
    } else if (tipo === "coordinacion") {
        tipoTexto = "Coordinación";
        nombre = $(`${container} [name="nombre_coordinacion"]`).val();
        const jefatura = $(`${container} [name="jefatura_asociada"] option:selected`).text();

        summaryHTML += `
                    <tr>
                        <th>Tipo de Cargo:</th>
                        <td>${tipoTexto}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>${nombre}</td>
                    </tr>
                    <tr>
                        <th>Jefatura Asociada:</th>
                        <td>${jefatura}</td>
                    </tr>
                `;
    }

    summaryHTML += `
                <tr>
                    <th>Responsable:</th>
                    <td>${responsable}</td>
                </tr>
                <tr>
                    <th>Descripción:</th>
                    <td>${descripcion}</td>
                </tr>
                <tr>
                    <th>Prioridad:</th>
                    <td>${prioridad.charAt(0).toUpperCase() + prioridad.slice(1)}</td>
                </tr>
                <tr>
                    <th>Tiempo Estimado:</th>
                    <td>${tiempo} ${tiempo == 1 ? "día" : "días"}</td>
                </tr>
            `;

    $("#resumen-cargo").html(summaryHTML);
}