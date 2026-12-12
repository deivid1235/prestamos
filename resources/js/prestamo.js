document.addEventListener('DOMContentLoaded', function () {
    const clienteSelect = document.getElementById('cliente_id');
    if (clienteSelect && !clienteSelect.tomselect) {
        new TomSelect('#cliente_id', {
            create: false,
            placeholder: 'Buscar cliente por nombre o DNI...',
            searchField: ['text'],
            maxOptions: 100,
            sortField: {field: 'text',direction: 'asc'},
            render: {
                no_results: function () {
                    return `
                        <div class="p-3 text-center text-gray-500 text-sm">
                            <i class="fas fa-search mr-1"></i>
                            No se encontraron clientes.
                        </div>`;
                }
            }
        });
    }
});


document.addEventListener('DOMContentLoaded', function () {
    const inputFotoGarantia = document.getElementById('foto_garantia');
    const previewFotoGarantia = document.getElementById('preview-foto-garantia');
    const placeholderFotoGarantia = document.getElementById('placeholder-foto-garantia');
    const eliminarFotoGarantia = document.getElementById('eliminar-foto-garantia');
    if (!inputFotoGarantia ||!previewFotoGarantia ||!placeholderFotoGarantia ||!eliminarFotoGarantia) return;
    let imagenGarantiaAnterior = null;
    inputFotoGarantia.addEventListener('change', function () {
        const archivo = this.files[0];
        if (!archivo) return;
        if (!['image/png', 'image/jpeg', 'image/webp'].includes(archivo.type)) {
            alert('Selecciona una imagen PNG, JPG o WEBP.');
            this.value = '';
            return;
        }
        if (imagenGarantiaAnterior) {
            URL.revokeObjectURL(imagenGarantiaAnterior);
        }
        imagenGarantiaAnterior = URL.createObjectURL(archivo);
        previewFotoGarantia.src = imagenGarantiaAnterior;
        previewFotoGarantia.classList.remove('hidden');
        placeholderFotoGarantia.classList.add('hidden');
        eliminarFotoGarantia.classList.remove('hidden');
        eliminarFotoGarantia.classList.add('flex');
    });
    eliminarFotoGarantia.addEventListener('click', function () {
        inputFotoGarantia.value = '';
        previewFotoGarantia.src = '';
        previewFotoGarantia.classList.add('hidden');
        placeholderFotoGarantia.classList.remove('hidden');
        eliminarFotoGarantia.classList.add('hidden');
        eliminarFotoGarantia.classList.remove('flex');
        if (imagenGarantiaAnterior) {
            URL.revokeObjectURL(imagenGarantiaAnterior);
            imagenGarantiaAnterior = null;
        }
    });
});




document.addEventListener('DOMContentLoaded', function () {
    const fotos = [
        {
            input: 'dni_foto',preview: 'preview-dni-foto',placeholder: 'placeholder-dni-foto',eliminar: 'eliminar-dni-foto'
        },
        {
            input: 'foto_vivienda',preview: 'preview-foto-vivienda',placeholder: 'placeholder-foto-vivienda',eliminar: 'eliminar-foto-vivienda'
        },
        {
            input: 'recibo_luz',preview: 'preview-recibo-luz',placeholder: 'placeholder-recibo-luz',eliminar: 'eliminar-recibo-luz'
        },
        {
            input: 'foto_adicional',preview: 'preview-foto-adicional',placeholder: 'placeholder-foto-adicional',eliminar: 'eliminar-foto-adicional'
        }
    ];
    fotos.forEach(config => {
        const input = document.getElementById(config.input);
        const preview = document.getElementById(config.preview);
        const placeholder = document.getElementById(config.placeholder);
        const btnEliminar = document.getElementById(config.eliminar);
        if (!input || !preview || !placeholder || !btnEliminar) {
            console.error('No se encontraron los elementos:', config.input);
            return;
        }
        let imagenAnterior = null;
        input.addEventListener('change', function () {
            const archivo = this.files[0];
            if (!archivo) return;
            const formatosPermitidos = [
                'image/png',
                'image/jpeg',
                'image/webp'
            ];
            if (!formatosPermitidos.includes(archivo.type)) {
                alert('Selecciona una imagen PNG, JPG o WEBP.');
                this.value = '';
                return;
            }
            if (imagenAnterior) {
                URL.revokeObjectURL(imagenAnterior);
            }
            imagenAnterior = URL.createObjectURL(archivo);
            preview.src = imagenAnterior;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
            btnEliminar.classList.remove('hidden');
            btnEliminar.classList.add('flex');
        });
        btnEliminar.addEventListener('click', function () {
            input.value = '';
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
            btnEliminar.classList.add('hidden');
            btnEliminar.classList.remove('flex');
            if (imagenAnterior) {
                URL.revokeObjectURL(imagenAnterior);
                imagenAnterior = null;
            }
        });
    });
});

