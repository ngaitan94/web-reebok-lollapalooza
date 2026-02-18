// Función para mostrar el modal con mensaje
function showModal(message, status) {
    const modal = document.getElementById('modal');
    const modalMessage = document.getElementById('modal-message');
    
    modalMessage.textContent = message;
    modalMessage.className = status === 'success' ? 'success' : 'error';
    
    modal.style.display = 'flex';
}

// Función para cerrar el modal
function closeModal() {
    document.getElementById('modal').style.display = 'none';
}

document.getElementById('close-modal').addEventListener('click', closeModal)