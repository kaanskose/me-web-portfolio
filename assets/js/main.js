// Sayfa tamamen yüklendiğinde çalış
document.addEventListener('DOMContentLoaded', () => {
    
    const modal = document.getElementById('orderModal');
    const closeBtn = document.querySelector('.close-btn');
    const selectButtons = document.querySelectorAll('.select-btn');
    const displaySpan = document.getElementById('templateNameDisplay');
    const hiddenInput = document.getElementById('selectedTemplateInput');

    // Her bir "Select & Start" butonunu dinle
    selectButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            // Butondaki data-template değerini al ("Corporate" veya "E-Commerce")
            const selectedService = e.target.getAttribute('data-template');
            
            // Modal içindeki metne ve gizli inputa bu değeri yazdır
            displaySpan.textContent = selectedService;
            hiddenInput.value = selectedService;
            
            // Modalı ekranda göster
            modal.style.display = 'block';
        });
    });

    // Çarpı ikonuna basınca modalı gizle
    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    // Pencere dışına (siyah alana) tıklayınca modalı gizle
    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});