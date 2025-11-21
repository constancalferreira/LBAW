document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggle-advanced');
    const adv = document.getElementById('advanced-search');

    if (toggleBtn && adv) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();

            // Toggle visibility
            const isVisible = adv.style.display !== 'none';
            adv.style.display = isVisible ? 'none' : 'block';

            // Change link text or style for feedback
            toggleBtn.textContent = isVisible ? 'Advanced Search' : 'Hide Advanced Search';
            toggleBtn.style.fontWeight = isVisible ? 'normal' : 'bold';
            toggleBtn.style.color = isVisible ? '#3B82F6' : '#1E40AF'; // blue -> darker blue
        });
    }
});
