document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 0) {
            header.style.backgroundColor = 'rgb(var(--x-color-background-rgb) / 0.25)';
            header.style.backdropFilter = 'blur(20px)';
        } else {
            header.style.backgroundColor = 'transparent';
            header.style.backdropFilter = 'none';
        }
    });
});
