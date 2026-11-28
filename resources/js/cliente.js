document.addEventListener('DOMContentLoaded', () => {
    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('preview-foto');
    const placeholderFoto = document.getElementById('placeholder-foto');
    const eliminarFoto = document.getElementById('eliminar-foto');
    if (!inputFoto || !previewFoto || !placeholderFoto || !eliminarFoto) return;
    let imagenAnterior = null;
    inputFoto.addEventListener('change', function () {
        const archivo = this.files[0];
        if (!archivo) return;
        if (!['image/png', 'image/jpeg', 'image/webp'].includes(archivo.type)) {
            alert('Selecciona una imagen PNG, JPG o WEBP.');
            this.value = '';
            return;
        }
        if (imagenAnterior) {
            URL.revokeObjectURL(imagenAnterior);
        }
        imagenAnterior = URL.createObjectURL(archivo);
        previewFoto.src = imagenAnterior;
        previewFoto.classList.remove('hidden');
        placeholderFoto.classList.add('hidden');
        eliminarFoto.classList.remove('hidden');
        eliminarFoto.classList.add('flex');
    });
    eliminarFoto.addEventListener('click', () => {
        inputFoto.value = '';
        previewFoto.src = '';
        previewFoto.classList.add('hidden');
        placeholderFoto.classList.remove('hidden');
        eliminarFoto.classList.add('hidden');
        eliminarFoto.classList.remove('flex');
        if (imagenAnterior) {
            URL.revokeObjectURL(imagenAnterior);
            imagenAnterior = null;
        }
    });
});

const inputFotoDni = document.getElementById('foto_dni');
const previewFotoDni = document.getElementById('preview-foto-dni');
const placeholderFotoDni = document.getElementById('placeholder-foto-dni');
const eliminarFotoDni = document.getElementById('eliminar-foto-dni');
if (inputFotoDni && previewFotoDni && placeholderFotoDni && eliminarFotoDni) {
    let imagenDniAnterior = null;
    inputFotoDni.addEventListener('change', function () {
        const archivo = this.files[0];
        if (!archivo) return;
        if (!['image/png', 'image/jpeg', 'image/webp'].includes(archivo.type)) {
            alert('Selecciona una imagen PNG, JPG o WEBP.');
            this.value = '';
            return;
        }
        if (imagenDniAnterior) {
            URL.revokeObjectURL(imagenDniAnterior);
        }
        imagenDniAnterior = URL.createObjectURL(archivo);
        previewFotoDni.src = imagenDniAnterior;
        previewFotoDni.classList.remove('hidden');
        placeholderFotoDni.classList.add('hidden');

        eliminarFotoDni.classList.remove('hidden');
        eliminarFotoDni.classList.add('flex');
    });
    eliminarFotoDni.addEventListener('click', () => {
        inputFotoDni.value = '';
        previewFotoDni.src = '';
        previewFotoDni.classList.add('hidden');
        placeholderFotoDni.classList.remove('hidden');
        eliminarFotoDni.classList.add('hidden');
        eliminarFotoDni.classList.remove('flex');
        if (imagenDniAnterior) {
            URL.revokeObjectURL(imagenDniAnterior);
            imagenDniAnterior = null;
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input[type="file"][name="foto"]').forEach(input => {
        const id = input.id.replace('edit_foto_', '');
        const preview = document.getElementById(`preview_foto_${id}`);
        const placeholder = document.getElementById(`placeholder_foto_${id}`);
        const btnQuitar = document.getElementById(`quitar_foto_${id}`);
        input.addEventListener('change', function () {
            const archivo = this.files[0];
            if (!archivo) return;
            if (!['image/png', 'image/jpeg', 'image/webp'].includes(archivo.type)) {
                alert('Selecciona una imagen PNG, JPG o WEBP.');
                this.value = '';
                return;
            }
            const url = URL.createObjectURL(archivo);
            preview.src = url;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
            btnQuitar.classList.remove('hidden');
        });
        btnQuitar.addEventListener('click', function () {
            input.value = '';
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
            btnQuitar.classList.add('hidden');
        });
    });
});


// Vista previa de Foto DNI
document.querySelectorAll('input[type="file"][name="foto_dni"]').forEach(input => {
    const id = input.id.replace('edit_foto_dni_', '');
    const preview = document.getElementById(`preview_foto_dni_${id}`);
    const placeholder = document.getElementById(`placeholder_foto_dni_${id}`);
    const btnQuitar = document.getElementById(`quitar_foto_dni_${id}`);
    input.addEventListener('change', function () {
        const archivo = this.files[0];
        if (!archivo) return;
        if (!['image/png', 'image/jpeg', 'image/webp'].includes(archivo.type)) {
            alert('Selecciona una imagen PNG, JPG o WEBP.');
            this.value = '';
            return;
        }
        preview.src = URL.createObjectURL(archivo);
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
        btnQuitar.classList.remove('hidden');
    });

    // Quitar imagen
    btnQuitar.addEventListener('click', function () {
        input.value = '';
        preview.src = '';
        preview.classList.add('hidden');
        placeholder.classList.remove('hidden');
        btnQuitar.classList.add('hidden');
    });
});
