
window.mostrarImagenMetodoPago = function (input) {
    const preview = document.getElementById('preview-metodo-pago');
    const btnQuitar = document.getElementById('quitar-imagen-metodo-pago');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.innerHTML = `
                <img  src="${e.target.result}"  alt="Imagen método de pago" 
                    class="w-full h-full object-cover">
            `;
            btnQuitar.classList.remove('hidden');
            btnQuitar.classList.add('flex');
        };
        reader.readAsDataURL(input.files[0]);
    }
};

window.quitarImagenMetodoPago = function (event) {
    event.preventDefault();
    event.stopPropagation();
    const input = document.getElementById('imagen_metodo_pago');
    const preview = document.getElementById('preview-metodo-pago');
    const btnQuitar = document.getElementById('quitar-imagen-metodo-pago');
    input.value = '';
    preview.innerHTML = `
        <span class="text-4xl font-light text-slate-300">+</span>
    `;
    btnQuitar.classList.add('hidden');
    btnQuitar.classList.remove('flex');
};



window.mostrarImagenMetodoPagoEditar = function (input, id) {
    const preview = document.getElementById(`preview-metodo-pago${id}`);
    const btnQuitar = document.getElementById(`quitar-imagen-metodo-pago${id}`);
    const inputEliminar = document.getElementById(`eliminar-imagen-metodo-pago${id}`);

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
            preview.innerHTML = `
                <img src="${e.target.result}"
                     alt="Imagen método de pago"
                     class="w-full h-full object-contain p-2">
            `;

            btnQuitar.classList.remove('hidden');
            btnQuitar.classList.add('flex');

            if (inputEliminar) inputEliminar.value = '0';
        };

        reader.readAsDataURL(input.files[0]);
    }
};

window.quitarImagenMetodoPagoEditar = function (event, id) {
    event.preventDefault();
    event.stopPropagation();
    const input = document.getElementById(`imagen_metodo_pago${id}`);
    const preview = document.getElementById(`preview-metodo-pago${id}`);
    const btnQuitar = document.getElementById(`quitar-imagen-metodo-pago${id}`);
    const inputEliminar = document.getElementById(`eliminar-imagen-metodo-pago${id}`);
    input.value = '';
    preview.innerHTML = `
        <span class="text-4xl font-light text-slate-300">+</span>
    `;
    btnQuitar.classList.add('hidden');
    btnQuitar.classList.remove('flex');

    if (inputEliminar) inputEliminar.value = '1';
};

