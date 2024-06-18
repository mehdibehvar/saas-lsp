document.addEventListener('DOMContentLoaded', function() {
    const drawerSection = document.querySelector('.drawer-section');
    const drawerSectionBtn = document.querySelector('.drawer-section-btn');

    drawerSectionBtn.addEventListener('click', function(event) {
        event.stopPropagation(); // جلوگیری از بسته شدن فوری دراور
        drawerSection.classList.toggle('active');
    });

    document.addEventListener('click', function(event) {
        if (!drawerSection.contains(event.target) && !drawerSectionBtn.contains(event.target)) {
            drawerSection.classList.remove('active');
        }
    });
});
