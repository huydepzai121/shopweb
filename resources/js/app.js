import '../sass/app.scss';
import * as bootstrap from 'bootstrap';

// Bootstrap initialization
window.bootstrap = bootstrap;

// Initialize tooltips
document.addEventListener('DOMContentLoaded', () => {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(el => new bootstrap.Tooltip(el));
});
