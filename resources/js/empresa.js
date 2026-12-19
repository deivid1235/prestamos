window.mostrarYapeQr = function (input) {
    const preview = document.getElementById('preview-yape-qr');
    const btnQuitar = document.getElementById('quitar-yape-qr');
    const inputEliminar = document.getElementById('eliminar_yape_qr');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.innerHTML = `
                <img src="${e.target.result}" 
                     alt="QR Yape" 
                     class="w-full h-full object-cover">
            `;
            btnQuitar.classList.remove('hidden');
            btnQuitar.classList.add('flex');
            if (inputEliminar) inputEliminar.value = '0';
        };
        reader.readAsDataURL(input.files[0]);
    }
};

window.quitarYapeQr = function (event) {
    event.preventDefault();
    event.stopPropagation();
    const input = document.getElementById('yape_qr');
    const preview = document.getElementById('preview-yape-qr');
    const btnQuitar = document.getElementById('quitar-yape-qr');
    const inputEliminar = document.getElementById('eliminar_yape_qr');
    input.value = '';
    preview.innerHTML = `
        <span class="text-4xl font-light text-slate-300">+</span>
    `;
    btnQuitar.classList.add('hidden');
    btnQuitar.classList.remove('flex');
    if (inputEliminar) inputEliminar.value = '1';
};