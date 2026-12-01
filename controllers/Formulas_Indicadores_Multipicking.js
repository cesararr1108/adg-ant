/**
 * Formulas para cÃ¡lculos de indicadores de Multipicking
 * Estas funciones manejan los cÃ¡lculos para la tabla de indicadores de separaciÃ³n
 */

/**
 * Calcula el tiempo en minutos basado en las horas de picking
 * @param {number} horasPicking - Tiempo de picking en horas
 * @returns {number} Tiempo en minutos redondeado a 2 decimales
 */
function calcularTiempoMinutos(horasPicking) {
    return parseFloat((horasPicking * 60).toFixed(2));
}

/**
 * Calcula el porcentaje de pedidos procesados
 * @param {number} numOts - NÃºmero de OTs para un separador
 * @param {number} totalOts - NÃºmero total de OTs
 * @returns {string} Porcentaje formateado con dos decimales
 */
function calcularPedidosProcesados(numOts, totalOts) {
    if (totalOts === 0) return "0.00%";
    return (numOts / totalOts * 100).toFixed(2) + "%";
}

/**
 * Calcula la productividad por OT
 * @param {number} numOts - NÃºmero de OTs para un separador
 * @param {number} horasPicking - Tiempo de picking en horas
 * @returns {number} Productividad por OT formateado con dos decimales
 */
function calcularProductividadPorOt(numOts, horasPicking) {
    if (horasPicking === 0) return 0;
    return parseFloat((numOts / horasPicking).toFixed(2));
}

/**
 * Calcula la productividad por SKU
 * @param {number} skuCount - NÃºmero de SKUs para un separador
 * @param {number} horasPicking - Tiempo de picking en horas
 * @returns {number} Productividad por SKU formateado con dos decimales
 */
function calcularProductividadPorSku(skuCount, horasPicking) {
    if (horasPicking === 0) return 0;
    return parseFloat((skuCount / horasPicking).toFixed(2));
}

/**
 * Calcula la productividad por Unidades
 * @param {number} unidades - NÃºmero de unidades para un separador
 * @param {number} horasPicking - Tiempo de picking en horas
 * @returns {number} Productividad por Unidades formateado con dos decimales
 */
function calcularProductividadPorUnidades(unidades, horasPicking) {
    if (horasPicking === 0) return 0;
    return parseFloat((unidades / horasPicking).toFixed(2));
}

/**
 * Calcula el tiempo en minutos por OT
 * @param {number} horasPicking - Tiempo de picking en horas
 * @param {number} numOts - NÃºmero de OTs para un separador
 * @returns {number} Tiempo en minutos por OT formateado con dos decimales
 */
function calcularTiempoMinutosPorOt(horasPicking, numOts) {
    if (numOts === 0) return 0;
    return parseFloat(((horasPicking * 60) / numOts).toFixed(2));
}

/**
 * Calcula la participaciÃ³n respecto al mejor SKU
 * @param {number} productividadSku - Productividad por SKU para un separador
 * @param {number} mejorProductividadSku - Mejor productividad por SKU entre todos los separadores
 * @returns {string} Porcentaje formateado con dos decimales
 */
function calcularParticipacionMejorSku(productividadSku, mejorProductividadSku) {
    if (mejorProductividadSku === 0) return "0.00%";
    return (productividadSku / mejorProductividadSku * 100).toFixed(2) + "%";
}

/**
 * Calcula el porcentaje de SKU ponderado al 60%
 * @param {number} skuSeparador - SKU procesados por el separador
 * @param {number} totalSku - Total de SKU procesados
 * @returns {number} Porcentaje ponderado al 60%
 */
function calcularPorcentajeSku(skuSeparador, totalSku) {
    if (totalSku === 0) return 0;
    return parseFloat(((skuSeparador / totalSku) * 60).toFixed(2));
}

/**
 * Calcula el porcentaje de cantidad ponderado al 40%
 * @param {number} cantidadSeparador - Cantidad procesada por el separador
 * @param {number} totalCantidad - Total de cantidad procesada
 * @returns {number} Porcentaje ponderado al 40%
 */
function calcularPorcentajeCantidad(cantidadSeparador, totalCantidad) {
    if (totalCantidad === 0) return 0;
    return parseFloat(((cantidadSeparador / totalCantidad) * 40).toFixed(2));
}

/**
 * Calcula la participaciÃ³n relativa al mejor total
 * @param {number} totalSeparador - Total del separador
 * @param {number} mejorTotal - Mejor total de todos los separadores
 * @return {string} Porcentaje de participaciÃ³n
 */
function calcularParticipacionMejorTotal(totalSeparador, mejorTotal) {
    if (!mejorTotal || mejorTotal === 0) return "0.00%";
    
    let porcentaje = (totalSeparador / mejorTotal) * 100;
    return porcentaje.toFixed(2) + "%";
}

/**
 * Calcula el ratio de canastas por OT
 * @param {number} canastas - NÃºmero de canastas
 * @param {number} ots - NÃºmero de OTs
 * @return {number} Ratio canastas/OT
 */
function calcularCanastasPorOt(canastas, ots) {
    if (!canastas || !ots || ots === 0) return 0;
    return parseFloat((canastas / ots).toFixed(2));
}

/**
 * Calcula canastas por operario (CanastasOT / sum(CanastasOT))
 * @param {number} canastasPorOt - Ratio canastas/OT del operario
 * @param {number} sumaCanastasOt - Suma total de canastas/OT de todos los operarios
 * @return {string} Porcentaje de participaciÃ³n
 */
function calcularCanastasPorOperario(canastasPorOt, sumaCanastasOt) {
    if (!canastasPorOt || !sumaCanastasOt || sumaCanastasOt === 0) return "0.00%";
    
    let porcentaje = (canastasPorOt / sumaCanastasOt) * 100;
    return porcentaje.toFixed(2) + "%";
}

/**
 * Calcula productividad por canasta (Canastas/OT dividido por tiempo en horas)
 * @param {number} canastasPorOt - Ratio canastas/OT
 * @param {number} tiempoHoras - Tiempo en horas
 * @return {number} Productividad por canasta
 */
function calcularProductividadPorCanasta(canastasPorOt, tiempoHoras) {
    if (!canastasPorOt || !tiempoHoras || tiempoHoras === 0) return 0;
    return parseFloat((canastasPorOt / tiempoHoras).toFixed(2));
}

/**
 * Calcula el tiempo por hora (Tiempo en horas dividido por nÃºmero de OTs)
 * @param {number} tiempoHoras - Tiempo en horas
 * @param {number} ots - NÃºmero de OTs
 * @return {number} Tiempo por hora
 */
function calcularTiempoPorHora(tiempoHoras, ots) {
    if (!tiempoHoras || !ots || ots === 0) return 0;
    return parseFloat((tiempoHoras / ots).toFixed(2));
}

/**
 * Calcula la participaciÃ³n relativa al mejor en canastas
 * @param {number} prodCanasta - Productividad por canasta del operario
 * @param {number} mejorProdCanasta - Mejor productividad por canasta
 * @return {string} Porcentaje de participaciÃ³n
 */
function calcularParticipacionMejorCanastas(prodCanasta, mejorProdCanasta) {
    if (mejorProdCanasta === 0 || prodCanasta === 0) return "0.00%";
    
    const participacion = (prodCanasta / mejorProdCanasta) * 100;
    return participacion.toFixed(2) + "%";
}

/**
 * Calcula el porcentaje de OTS ponderado al 50%
 * @param {number} ots - NÃºmero de OTS del operario
 * @param {number} totalOts - Total de OTS
 * @return {number} Porcentaje ponderado al 50%
 */
function calcularPorcentajeOts(ots, totalOts) {
    if (totalOts === 0) return 0;
    
    // Calcular el porcentaje y ponderar al 50%
    return (ots / totalOts) * 50;
}

/**
 * Calcula el porcentaje de CANASTAS/OT ponderado al 50%
 * @param {number} canastasPorOt - Ratio CANASTAS/OT del operario
 * @param {number} sumaCanastasPorOt - Suma total de CANASTAS/OT
 * @return {number} Porcentaje ponderado al 50%
 */
function calcularPorcentajeCanastasOt(canastasPorOt, sumaCanastasPorOt) {
    if (!canastasPorOt || !sumaCanastasPorOt || sumaCanastasPorOt === 0) return 0;
    return parseFloat(((canastasPorOt / sumaCanastasPorOt) * 50).toFixed(2));
}

/**
 * Calcula la productividad por unidades
 * @param {number} unidades - NÃºmero de unidades procesadas
 * @param {number} horasTrabajadas - Tiempo trabajado en horas
 * @returns {number} Productividad por unidades formateado con dos decimales
 */
function calcularProductividadPorUnidades(unidades, horasTrabajadas) {
    if (!unidades || !horasTrabajadas || horasTrabajadas === 0) return 0;
    return parseFloat((unidades / horasTrabajadas).toFixed(2));
}