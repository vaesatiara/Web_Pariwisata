// JavaScript untuk halaman favorite
document.addEventListener('DOMContentLoaded', function () {
    // Cek jika ada favorit
    checkEmptyState();

    // Filter functionality
    setupFilterButtons();
});

function checkEmptyState() {
    const favoriteItems = document.querySelectorAll('.favorite-item');
    const emptyState = document.getElementById('emptyState');

    if (favoriteItems.length === 0) {
        emptyState.style.display = 'block';
    } else {
        emptyState.style.display = 'none';
    }
}

function removeFavorite(button) {
    const favoriteItem = button.closest('.favorite-item');

    // Animasi penghapusan
    favoriteItem.style.opacity = '0';
    favoriteItem.style.transform = 'scale(0.8)';

    setTimeout(() => {
        favoriteItem.remove();
        checkEmptyState();
        showNotification('Destinasi dihapus dari favorit');
    }, 300);
}

function setupFilterButtons() {
    const filterButtons = document.querySelectorAll('.tag-btn');

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));

            // Add active class to clicked button
            this.classList.add('active');

            // Filter logic bisa ditambahkan di sini
            const filter = this.textContent;
            console.log('Filter by:', filter);
        });
    });
}

function showNotification(message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #e91e8c;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 5px;
        z-index: 1000;
        animation: slideIn 0.3s ease;
    `;

    document.body.appendChild(notification);

    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Tambahkan animasi CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);