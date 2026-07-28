

document.addEventListener('DOMContentLoaded', function () {


    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function () {
            navMenu.classList.toggle('open');
        });
    }

  
    const form = document.getElementById('biodataForm');

    if (form) {
        form.addEventListener('submit', function (e) {
            let isValid = true;

          
            form.querySelectorAll('.error-text').forEach(el => el.style.display = 'none');
            form.querySelectorAll('input, select, textarea').forEach(el => el.style.borderColor = '');

           
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value || !field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#d93025';
                    const errorEl = field.parentElement.querySelector('.error-text');
                    if (errorEl) errorEl.style.display = 'block';
                }
            });

            
            const emailField = document.getElementById('email');
            if (emailField && emailField.value) {
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(emailField.value)) {
                    isValid = false;
                    emailField.style.borderColor = '#d93025';
                    alert('Please enter a valid email address.');
                }
            }

            
            const ageField = document.getElementById('age');
            if (ageField && ageField.value) {
                const ageVal = parseInt(ageField.value, 10);
                if (isNaN(ageVal) || ageVal <= 0 || ageVal > 120) {
                    isValid = false;
                    ageField.style.borderColor = '#d93025';
                    alert('Please enter a valid age between 1 and 120.');
                }
            }

            
            const birthdayField = document.getElementById('birthday');
            if (birthdayField && birthdayField.value) {
                const entered = new Date(birthdayField.value + 'T00:00:00');
                const minDate = new Date('1900-01-01T00:00:00');
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                if (entered < minDate || entered > today) {
                    isValid = false;
                    birthdayField.style.borderColor = '#d93025';
                    const errorEl = birthdayField.parentElement.querySelector('.error-text');
                    if (errorEl) errorEl.style.display = 'block';
                }
            }

            
            const photoField = document.getElementById('photo');
            if (photoField && photoField.files.length > 0) {
                const maxSize = 2 * 1024 * 1024; // 2MB
                if (photoField.files[0].size > maxSize) {
                    isValid = false;
                    alert('Profile picture must be smaller than 2MB.');
                }
            }

            if (!isValid) {
                e.preventDefault();
                const firstError = form.querySelector('[style*="border-color: rgb(217, 48, 37)"]');
                if (firstError) firstError.focus();
            }
        });
    }

    
    document.querySelectorAll('.btn-delete-confirm').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const name = btn.getAttribute('data-name') || 'this record';
            if (!confirm('Are you sure you want to delete "' + name + '"? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    
    const searchInput = document.getElementById('liveSearchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const filter = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('#recordsTable tbody tr');
            rows.forEach(function (row) {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }
});
