document.addEventListener('DOMContentLoaded', function () {
    const selectorBotones = '#btnGenerarCuotas, .btnGenerarCuotas';
    const formulariosRegistrados = new WeakSet();
    const valoresIniciales = new WeakMap();
    function aCentimos(numero) {
        return Math.round((Number(numero) + Number.EPSILON) * 100);
    }
    function deCentimos(numero) {
        return Number((numero / 100).toFixed(2));
    }
    function formatearMonto(numero) {
        return Number(numero || 0).toLocaleString('es-PE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    function formatoMoneda(numero) {
        return 'S/ ' + formatearMonto(numero);
    }
    function mostrarAlerta(mensaje, tipo = 'error') {
        let alerta = document.getElementById('alertaError');
        if (!alerta) {
            alerta = document.createElement('div');
            alerta.id = 'alertaError';
            alerta.className =
                'fixed top-4 left-1/2 -translate-x-1/2 z-[999999]';
            document.body.appendChild(alerta);
        }
        const configuracion = {
            error: {
                clase: 'bg-red-50 border-red-100 text-red-600',
                icono: 'fa-circle-exclamation',
                color: 'text-red-500'
            },
            success: {
                clase: 'bg-emerald-50 border-emerald-100 text-emerald-600',
                icono: 'fa-circle-check',
                color: 'text-emerald-500'
            },
            warning: {
                clase: 'bg-amber-50 border-amber-100 text-amber-700',
                icono: 'fa-triangle-exclamation',
                color: 'text-amber-500'
            }
        };

        const estilo = configuracion[tipo] || configuracion.error;

        alerta.innerHTML = `
            <div class="flex items-center gap-2 border text-sm font-medium
                px-5 py-3 rounded-lg shadow-lg ${estilo.clase}">
                <i class="fa-solid ${estilo.icono} ${estilo.color}"></i>
                <span></span>
            </div>
        `;
        alerta.querySelector('span').textContent = mensaje;
        clearTimeout(alerta.timeout);
        alerta.timeout = setTimeout(function () {
            alerta.remove();
        }, 3500);
    }

    function obtenerFirmaFinanciera(formulario) {
        const campos = [
            'monto',
            'tasa_interes',
            'formato_pago',
            'tipo_interes_id',
            'plazo_prestamo_id',
            'fecha_inicio',
            'fecha_primer_pago'
        ];

        return campos.map(function (nombre) {
            const campo = formulario.querySelector(`[name="${nombre}"]`);

            if (!campo) {
                return '';
            }
            const valor = campo.value.trim();

            if (nombre === 'monto') {
                return String(aCentimos(valor || 0));
            }

            if (nombre === 'tasa_interes') {
                return String(Number(valor || 0).toFixed(6));
            }

            return valor;
        }).join('|');
    }

    function esEdicion(formulario) {
        const metodo = formulario.querySelector('[name="_method"]');

        return metodo
            ? ['PUT', 'PATCH'].includes(metodo.value.toUpperCase())
            : false;
    }

    function obtenerElementos(boton) {
        const prestamoId = boton.dataset.prestamoId || null;
        const formulario = boton.closest('form');
        const modal = boton.closest('[id^="modalEditarPrestamo"]');
        const contexto = formulario || modal || document;

        function buscar(campo) {
            return contexto.querySelector(`[name="${campo}"]`);
        }

        const monto = buscar('monto');
        const tasa = buscar('tasa_interes');
        const formato = buscar('formato_pago');
        const fecha = buscar('fecha_primer_pago');
        const plazo = buscar('plazo_prestamo_id');

        let inputCuotas = contexto.querySelector(
            '[name="cuotas_json"], [name="cuotas"], #cuotas_json'
        );

        if (!inputCuotas && !prestamoId) {
            inputCuotas = document.getElementById('cuotas_json');
        }

        let tbody;
        let contenedor;
        let mensaje;

        if (prestamoId) {
            tbody = document.getElementById('tbodyCuotas' + prestamoId);
            contenedor = document.getElementById('contenedorCuotas' + prestamoId);
            mensaje = document.getElementById('mensajeSinCuotas' + prestamoId);
        } else {
            tbody = document.getElementById('tbodyCuotas');
            contenedor = document.getElementById('contenedorCuotas');
            mensaje = document.getElementById('mensajeSinCuotas');
        }
        return {prestamoId,formulario,contexto,monto,tasa,formato,fecha,plazo,inputCuotas,tbody,contenedor,mensaje};
    }

    function formatearFecha(fecha) {
        const anio = fecha.getFullYear();
        const mes = String(fecha.getMonth() + 1).padStart(2, '0');
        const dia = String(fecha.getDate()).padStart(2, '0');
        return `${anio}-${mes}-${dia}`;
    }
    function incrementarFecha(fecha, formato) {
        if (formato.includes('diario')) {
            fecha.setDate(fecha.getDate() + 1);
        } else if (formato.includes('semanal')) {
            fecha.setDate(fecha.getDate() + 7);
        } else if (formato.includes('quincenal')) {
            fecha.setDate(fecha.getDate() + 15);
        } else {
            const diaOriginal = fecha.getDate();

            fecha.setDate(1);
            fecha.setMonth(fecha.getMonth() + 1);

            const ultimoDia = new Date(
                fecha.getFullYear(),
                fecha.getMonth() + 1,
                0
            ).getDate();

            fecha.setDate(Math.min(diaOriginal, ultimoDia));
        }
    }
    function generarCuotasJS(boton) {
        const elementos = obtenerElementos(boton);

        const { prestamoId, monto, tasa,formato, fecha,plazo,inputCuotas} = elementos;
        if (!monto || !tasa || !formato || !fecha || !plazo) {
            mostrarAlerta('No se encontraron todos los campos del préstamo.');
            return false;
        }
        if (!inputCuotas) {
            mostrarAlerta('No se encontró el campo para guardar las cuotas.');
            return false;
        }
        
        inputCuotas.dataset.modificadas = 'false';
        inputCuotas.value = '';

        const capitalInicial = Number(monto.value);
        const tasaPorcentaje = Number(tasa.value);
        const formatoPago = formato.value.trim().toLowerCase();
        const fechaInput = fecha.value;

        if (!Number.isFinite(capitalInicial) || capitalInicial <= 0) {
            mostrarAlerta('Ingresa un monto válido.');
            return false;
        }

        if (!Number.isFinite(tasaPorcentaje) || tasaPorcentaje < 0) {
            mostrarAlerta('Ingresa una tasa de interés válida.');
            return false;
        }

        if (!formatoPago) {
            mostrarAlerta('Selecciona el formato de pago.');
            return false;
        }

        if (!fechaInput) {
            mostrarAlerta('Selecciona la fecha del primer pago.');
            return false;
        }

        if (!plazo.value) {
            mostrarAlerta('Selecciona el plazo del préstamo.');
            return false;
        }

        const opcion = plazo.options[plazo.selectedIndex];
        const cantidadCuotas = parseInt(opcion.dataset.cantidad, 10);

        if (!Number.isInteger(cantidadCuotas) || cantidadCuotas <= 0) {
            mostrarAlerta(
                'El plazo seleccionado no tiene una cantidad de cuotas válida.'
            );
            return false;
        }

        const partesFecha = fechaInput.split('-').map(Number);

        if (partesFecha.length !== 3) {
            mostrarAlerta('La fecha del primer pago no es válida.');
            return false;
        }

        const [anio, mes, dia] = partesFecha;
        const fechaActual = new Date(anio, mes - 1, dia);

        if (
            fechaActual.getFullYear() !== anio ||
            fechaActual.getMonth() !== mes - 1 ||
            fechaActual.getDate() !== dia
        ) {
            mostrarAlerta('La fecha del primer pago no es válida.');
            return false;
        }

        const capitalInicialCentimos = aCentimos(capitalInicial);
        const tasaPeriodo = tasaPorcentaje / 100;

        let cuotaFijaCentimos;

        if (tasaPeriodo > 0) {
            const factor = Math.pow(1 + tasaPeriodo, cantidadCuotas);

            const cuotaFija = capitalInicial * (
                tasaPeriodo * factor
            ) / (
                factor - 1
            );

            cuotaFijaCentimos = aCentimos(cuotaFija);
        } else {
            cuotaFijaCentimos = Math.round(
                capitalInicialCentimos / cantidadCuotas
            );
        }

        let saldoCentimos = capitalInicialCentimos;
        const cuotas = [];

        for (let i = 1; i <= cantidadCuotas; i++) {
            const saldoAnteriorCentimos = saldoCentimos;

            const interesCentimos = Math.round(
                saldoAnteriorCentimos * tasaPeriodo
            );

            let capitalCentimos = cuotaFijaCentimos - interesCentimos;

            if (i === cantidadCuotas) {
                capitalCentimos = saldoAnteriorCentimos;
            }

            capitalCentimos = Math.min(
                Math.max(capitalCentimos, 0),
                saldoAnteriorCentimos
            );

            saldoCentimos = Math.max(
                0,
                saldoAnteriorCentimos - capitalCentimos
            );

            const montoCapital = deCentimos(capitalCentimos);
            const montoInteres = deCentimos(interesCentimos);
            const montoCuota = deCentimos(
                capitalCentimos + interesCentimos
            );

            cuotas.push({
                numero_cuota: i,
                fecha_vencimiento: formatearFecha(fechaActual),
                monto_capital: montoCapital,
                monto_interes: montoInteres,
                monto_cuota: montoCuota,
                monto_pagado: 0,
                saldo_pendiente: deCentimos(saldoCentimos),
                fecha_pago: null,
                estado: 'pendiente',
                observacion: null
            });

            incrementarFecha(fechaActual, formatoPago);
        }

        const capitalTotalCentimos = cuotas.reduce(
            (total, cuota) => total + aCentimos(cuota.monto_capital),
            0
        );

        if (
            cuotas.length !== cantidadCuotas ||
            capitalTotalCentimos !== capitalInicialCentimos ||
            saldoCentimos !== 0
        ) {
            mostrarAlerta(
                'El cronograma no coincide con el nuevo monto del préstamo.'
            );
            return false;
        }

        let capitalAcumuladoCentimos = 0;

        for (let i = 0; i < cuotas.length; i++) {
            capitalAcumuladoCentimos += aCentimos(
                cuotas[i].monto_capital
            );

            const saldoEsperadoCentimos = Math.max(
                0,
                capitalInicialCentimos - capitalAcumuladoCentimos
            );

            if (
                aCentimos(cuotas[i].saldo_pendiente) !== saldoEsperadoCentimos
            ) {
                mostrarAlerta(
                    `El saldo pendiente de la cuota ${i + 1} es incorrecto.`
                );
                return false;
            }
        }

        if (!mostrarCuotas(cuotas, elementos)) {
            return false;
        }

        inputCuotas.value = JSON.stringify(cuotas);
        inputCuotas.dataset.modificadas = 'true';

        console.log('Préstamo:', prestamoId || 'Nuevo');
        console.log('Cuotas generadas:', cuotas);
        console.log('Capital total:', deCentimos(capitalTotalCentimos));
        console.log('Saldo final:', deCentimos(saldoCentimos));
        console.log('JSON enviado:', inputCuotas.value);

        mostrarAlerta(
            `Se generaron correctamente las ${cuotas.length} cuotas.`,
            'success'
        );

        return true;
    }

    function mostrarCuotas(cuotas, elementos) {
        const { tbody, contenedor, mensaje } = elementos;

        if (!tbody) {
            console.error('No se encontró el tbody del cronograma.');
            mostrarAlerta('No se encontró la tabla de cuotas.');
            return false;
        }

        tbody.replaceChildren();

        let totalCapitalCentimos = 0;
        let totalInteresCentimos = 0;
        let totalCuotasCentimos = 0;

        cuotas.forEach(function (cuota) {
            totalCapitalCentimos += aCentimos(cuota.monto_capital);
            totalInteresCentimos += aCentimos(cuota.monto_interes);
            totalCuotasCentimos += aCentimos(cuota.monto_cuota);

            const fila = document.createElement('tr');

            fila.className = 'hover:bg-indigo-50/50 transition-colors';

            const fecha = cuota.fecha_vencimiento
                .split('-')
                .reverse()
                .join('/');

            fila.innerHTML = `
                <td class="px-4 py-3 text-center font-semibold text-slate-700">
                    ${cuota.numero_cuota}
                </td>
                <td class="px-4 py-3 text-slate-600">
                    <i class="far fa-calendar-alt text-slate-400 mr-1"></i>
                    ${fecha}
                </td>
                <td class="px-4 py-3 text-right text-slate-700">
                    S/ ${formatearMonto(cuota.monto_capital)}
                </td>
                <td class="px-4 py-3 text-right text-amber-700">
                    S/ ${formatearMonto(cuota.monto_interes)}
                </td>
                <td class="px-4 py-3 text-right font-semibold text-slate-800">
                    S/ ${formatearMonto(cuota.monto_cuota)}
                </td>
                <td class="px-4 py-3 text-right text-emerald-700">
                    S/ ${formatearMonto(cuota.monto_pagado)}
                </td>
                <td class="px-4 py-3 text-right font-semibold text-red-600">
                    S/ ${formatearMonto(cuota.saldo_pendiente)}
                </td>
                <td class="px-4 py-3 text-center">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full
                        text-xs font-semibold bg-amber-100 text-amber-700">
                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-amber-500"></span>
                        Pendiente
                    </span>
                </td>
            `;

            tbody.appendChild(fila);
        });

        actualizarTotales(
            elementos.prestamoId,
            deCentimos(totalCapitalCentimos),
            deCentimos(totalInteresCentimos),
            deCentimos(totalCuotasCentimos),
            cuotas.length
        );

        if (mensaje) {
            mensaje.classList.add('hidden');
        }

        if (contenedor) {
            contenedor.classList.remove('hidden');
        }

        return true;
    }

    function actualizarTotales(prestamoId, capital, interes, total, cantidad) {
        const sufijo = prestamoId || '';

        function actualizar(id, valor) {
            const elemento = document.getElementById(id + sufijo);

            if (elemento) {
                elemento.textContent = valor;
            }
        }

        actualizar('cantidadCuotas', cantidad + ' cuotas');
        actualizar('totalCapital', formatoMoneda(capital));
        actualizar('totalInteres', formatoMoneda(interes));
        actualizar('totalCuotas', formatoMoneda(total));
        actualizar('footerCapital', formatoMoneda(capital));
        actualizar('footerInteres', formatoMoneda(interes));
        actualizar('footerCuotas', formatoMoneda(total));
    }

    function calcularTotales(prestamoId) {
        const tbody = document.getElementById('tbodyCuotas' + prestamoId);

        if (!tbody) return;

        const filas = tbody.querySelectorAll('tr');

        let capitalCentimos = 0;
        let interesCentimos = 0;
        let totalCentimos = 0;
        let cantidad = 0;

        filas.forEach(function (fila) {
            const celdas = fila.querySelectorAll('td');

            if (celdas.length !== 8) return;

            function obtenerImporte(indice) {
                const texto = celdas[indice].textContent
                    .replace('S/', '')
                    .replace(/,/g, '')
                    .trim();

                return aCentimos(parseFloat(texto) || 0);
            }

            capitalCentimos += obtenerImporte(2);
            interesCentimos += obtenerImporte(3);
            totalCentimos += obtenerImporte(4);
            cantidad++;
        });

        actualizarTotales(
            prestamoId,
            deCentimos(capitalCentimos),
            deCentimos(interesCentimos),
            deCentimos(totalCentimos),
            cantidad
        );
    }

    document.querySelectorAll('[id^="tbodyCuotas"]').forEach(function (tbody) {
        const prestamoId = tbody.id.replace('tbodyCuotas', '');
        calcularTotales(prestamoId);
    });

    document.addEventListener('click', function (event) {
        const objetivo = event.target;

        if (!(objetivo instanceof Element)) return;

        const boton = objetivo.closest(selectorBotones);

        if (!boton) return;

        event.preventDefault();
        generarCuotasJS(boton);
    });

    document.querySelectorAll('form').forEach(function (formulario) {
        const tieneGenerador = formulario.querySelector(selectorBotones);

        const input = formulario.querySelector(
            '[name="cuotas_json"], [name="cuotas"], #cuotas_json'
        );

        if (!tieneGenerador && !input) return;
        if (formulariosRegistrados.has(formulario)) return;

        formulariosRegistrados.add(formulario);

        valoresIniciales.set(
            formulario,
            obtenerFirmaFinanciera(formulario)
        );

        if (input) {
            input.dataset.modificadas = 'false';
        }

        formulario.addEventListener('submit', function (event) {
            const edicion = esEdicion(formulario);

            const firmaInicial = valoresIniciales.get(formulario);
            const firmaActual = obtenerFirmaFinanciera(formulario);

            const condicionesFinancierasCambiadas =
                firmaInicial !== firmaActual;

            const cuotasModificadas =
                input?.dataset.modificadas === 'true';

            if (edicion && !condicionesFinancierasCambiadas) {
                return;
            }

            if (edicion && condicionesFinancierasCambiadas && !cuotasModificadas) {
                event.preventDefault();

                mostrarAlerta(
                    'Has cambiado las condiciones del préstamo. Primero debes generar las nuevas cuotas.'
                );

                return;
            }

            if (!input) {
                event.preventDefault();

                mostrarAlerta('No se encontró el campo cuotas_json.');

                return;
            }

            const valor = input.value.trim();

            if (!valor) {
                event.preventDefault();

                mostrarAlerta(
                    'Primero debes generar las cuotas del préstamo.'
                );

                return;
            }

            try {
                const cuotas = JSON.parse(valor);

                if (!Array.isArray(cuotas) || cuotas.length === 0) {
                    event.preventDefault();

                    mostrarAlerta('Debes generar las cuotas del préstamo.');

                    return;
                }

                const cuotasValidas = cuotas.every(function (cuota, index) {
                    return (
                        Number(cuota.numero_cuota) === index + 1 &&
                        Number.isFinite(Number(cuota.monto_capital)) &&
                        Number.isFinite(Number(cuota.monto_interes)) &&
                        Number.isFinite(Number(cuota.monto_cuota)) &&
                        Number.isFinite(Number(cuota.saldo_pendiente)) &&
                        Boolean(cuota.fecha_vencimiento) &&
                        aCentimos(cuota.monto_capital) >= 0 &&
                        aCentimos(cuota.monto_interes) >= 0 &&
                        aCentimos(cuota.monto_cuota) ===
                            aCentimos(cuota.monto_capital) +
                            aCentimos(cuota.monto_interes)
                    );
                });

                if (!cuotasValidas) {
                    event.preventDefault();

                    mostrarAlerta(
                        'Una o más cuotas tienen datos incorrectos.'
                    );

                    return;
                }

                const montoPrestamo = formulario.querySelector(
                    '[name="monto"]'
                );

                if (!montoPrestamo) {
                    event.preventDefault();

                    mostrarAlerta('No se encontró el monto del préstamo.');

                    return;
                }

                const capitalInicialCentimos = aCentimos(
                    montoPrestamo.value
                );

                const capitalTotal = cuotas.reduce(
                    (total, cuota) =>
                        total + aCentimos(cuota.monto_capital),
                    0
                );

                if (capitalTotal !== capitalInicialCentimos) {
                    event.preventDefault();

                    mostrarAlerta(
                        'El capital de las cuotas no coincide con el monto del préstamo.'
                    );

                    return;
                }

                let capitalAcumulado = 0;

                for (let i = 0; i < cuotas.length; i++) {
                    capitalAcumulado += aCentimos(
                        cuotas[i].monto_capital
                    );

                    const saldoEsperado = Math.max(
                        0,
                        capitalInicialCentimos - capitalAcumulado
                    );

                    if (
                        aCentimos(cuotas[i].saldo_pendiente) !== saldoEsperado
                    ) {
                        event.preventDefault();

                        mostrarAlerta(
                            `El saldo pendiente de la cuota ${i + 1} es incorrecto.`
                        );

                        return;
                    }
                }

                const saldoFinal = Number(
                    cuotas[cuotas.length - 1].saldo_pendiente
                );

                if (Math.abs(saldoFinal) > 0.01) {
                    event.preventDefault();

                    mostrarAlerta(
                        'La última cuota debe dejar el saldo en cero.'
                    );

                    return;
                }

            } catch (error) {
                event.preventDefault();

                mostrarAlerta(
                    'El cronograma de cuotas no tiene un formato válido.'
                );

                console.error(error);
            }
        });
    });

    window.generarCuotasJS = function (boton) {
        if (boton instanceof HTMLElement) {
            return generarCuotasJS(boton);
        }

        if (typeof boton === 'string') {
            const botonEditar = document.querySelector(
                `.btnGenerarCuotas[data-prestamo-id="${boton}"]`
            );

            if (botonEditar) {
                return generarCuotasJS(botonEditar);
            }
        }

        const botonNuevo = document.getElementById('btnGenerarCuotas');

        if (botonNuevo) {
            return generarCuotasJS(botonNuevo);
        }

        return false;
    };

    console.log('Sistema de cuotas inicializado correctamente.');
});
