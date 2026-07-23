document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('orderForm');

    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault(); // Formun klasik sayfa yenileme eylemini engelliyoruz

            const formData = new FormData(form);

            // Fetch API ile veriyi arkada process_form.php'ye yolluyoruz
            fetch('core/process_form.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message); // Sunucudan gelen mesajı göster
                
                if (data.status === 'success') {
                    form.reset(); // Formu temizle
                    document.getElementById('orderModal').style.display = 'none'; // Modalı kapat
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An unexpected error occurred. Please try again.');
            });
        });
    }
});