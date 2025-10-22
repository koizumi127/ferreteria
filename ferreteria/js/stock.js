document.addEventListener('DOMContentLoaded', () => {
    const guardarStock = document.querySelector('.form-container .btn-green');
    guardarStock.addEventListener('click', () => {
        alert("El stock fue actualizado correctamente.");
    });
});
