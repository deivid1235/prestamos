
document.addEventListener('DOMContentLoaded', function () {

    const monto = document.getElementById('monto');
    const tasa = document.getElementById('tasa_interes');
    const tipoInteres = document.getElementById('tipo_interes_id');
    const plazo = document.getElementById('plazo_prestamo_id');
    const resultado = document.getElementById('monto_a_pagar');

    if (!monto || !tasa || !tipoInteres || !plazo || !resultado) {
        console.error('No se encontraron todos los campos del préstamo.');
        return;
    }

    const moneda = new Intl.NumberFormat('es-PE', {
        style: 'currency',
        currency: 'PEN',
        minimumFractionDigits: 2
    });

    function calcularMonto() {

        const capital = parseFloat(monto.value) || 0;
        const porcentaje = parseFloat(tasa.value) || 0;

        const opcionTipo = tipoInteres.options[tipoInteres.selectedIndex];
        const tipo = (opcionTipo?.dataset.tipo || '').toLowerCase();

        const opcionPlazo = plazo.options[plazo.selectedIndex];

        // Obtener el plazo en días desde data-dias
        const dias = parseFloat(opcionPlazo?.dataset.dias) || 0;

        // Convertir los días a meses (mes comercial de 30 días)
        const meses = dias / 30;

        let interes = 0;
        let total = 0;

        if (capital <= 0 || porcentaje < 0 || dias <= 0 || !tipo) {
            resultado.value = '';
            return;
        }

        const tasaDecimal = porcentaje / 100;

        // INTERÉS SIMPLE
        if (tipo.includes('simple')) {

            interes = capital * tasaDecimal * meses;

        }

        // INTERÉS COMPUESTO MENSUAL
        else if (tipo.includes('compuesto')) {

            total = capital * Math.pow(1 + tasaDecimal, meses);
            interes = total - capital;

        }

        // INTERÉS DIARIO
        else if (tipo.includes('diario')) {

            interes = capital * tasaDecimal * dias;

        }

        // INTERÉS FIJO
        else if (tipo.includes('fijo')) {

            interes = capital * tasaDecimal;

        }

        // INTERÉS MENSUAL
        else if (tipo.includes('mensual')) {

            interes = capital * tasaDecimal * meses;

        }

        else {
            resultado.value = 'Tipo de interés no configurado';
            return;
        }

        total = capital + interes;

        resultado.value = moneda.format(total);
    }

    // Detectar cambios en los campos
    [monto, tasa, tipoInteres, plazo].forEach(element => {

        element.addEventListener('input', calcularMonto);
        element.addEventListener('change', calcularMonto);

    });

    // Calcular al cargar
    calcularMonto();

});
