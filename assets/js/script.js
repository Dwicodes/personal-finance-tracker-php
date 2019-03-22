// Fungsi untuk konfirmasi sebelum hapus transaksi
function konfirmasiHapus(id) {
    if (confirm("Apakah Anda yakin ingin menghapus transaksi ini?")) {
        window.location.href = "../process/hapus_process.php?id=" + id;
    }
}

// Format angka sebagai rupiah
function formatRupiah(angka, prefix = 'Rp ') {
    let number_string = angka.replace(/[^,\d]/g, '').toString();
    let split = number_string.split(',');
    let sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    
    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }
    
    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return prefix + rupiah;
}

// Validasi form di client side
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    // Reset previous error messages
    const errorMessages = form.querySelectorAll('.error-message');
    errorMessages.forEach(msg => msg.remove());
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'Field ini wajib diisi');
            isValid = false;
        }
    });
    
    // Validasi khusus untuk field jumlah
    const jumlahField = form.querySelector('input[name="jumlah"]');
    if (jumlahField && jumlahField.value) {
        const jumlah = parseFloat(jumlahField.value);
        if (jumlah <= 0) {
            showFieldError(jumlahField, 'Jumlah harus lebih dari 0');
            isValid = false;
        }
    }
    
    // Validasi tanggal tidak boleh di masa depan
    const tanggalField = form.querySelector('input[name="tanggal"]');
    if (tanggalField && tanggalField.value) {
        const selectedDate = new Date(tanggalField.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate > today) {
            showFieldError(tanggalField, 'Tanggal tidak boleh di masa depan');
            isValid = false;
        }
    }
    
    return isValid;
}

// Tampilkan error message untuk field
function showFieldError(field, message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    errorDiv.style.color = '#dc3545';
    errorDiv.style.fontSize = '12px';
    errorDiv.style.marginTop = '5px';
    
    field.parentNode.appendChild(errorDiv);
    field.style.borderColor = '#dc3545';
}

// Auto-format input jumlah
function formatJumlahInput(input) {
    input.addEventListener('input', function() {
        // Hapus semua karakter non-digit kecuali titik
        let value = this.value.replace(/[^0-9.]/g, '');
        
        // Pastikan hanya ada satu titik
        const parts = value.split('.');
        if (parts.length > 2) {
            value = parts[0] + '.' + parts.slice(1).join('');
        }
        
        this.value = value;
    });
}

// Loading state untuk tombol
function setButtonLoading(button, loading = true) {
    if (loading) {
        button.disabled = true;
        button.dataset.originalText = button.textContent;
        button.textContent = 'Loading...';
    } else {
        button.disabled = false;
        button.textContent = button.dataset.originalText;
    }
}

// Notifikasi toast sederhana
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    
    // Styling
    Object.assign(toast.style, {
        position: 'fixed',
        top: '20px',
        right: '20px',
        padding: '12px 20px',
        borderRadius: '5px',
        color: 'white',
        fontWeight: 'bold',
        zIndex: '9999',
        opacity: '0',
        transition: 'opacity 0.3s ease'
    });
    
    // Warna berdasarkan type
    switch (type) {
        case 'success':
            toast.style.backgroundColor = '#28a745';
            break;
        case 'error':
            toast.style.backgroundColor = '#dc3545';
            break;
        case 'warning':
            toast.style.backgroundColor = '#ffc107';
            toast.style.color = '#212529';
            break;
        default:
            toast.style.backgroundColor = '#007bff';
    }
    
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.style.opacity = '1';
    }, 100);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 3000);
}

// Konfirmasi dengan styling yang lebih baik
function customConfirm(message, callback) {
    const modal = document.createElement('div');
    modal.className = 'custom-modal';
    modal.innerHTML = `
        <div class="modal-backdrop"></div>
        <div class="modal-content">
            <h3>Konfirmasi</h3>
            <p>${message}</p>
            <div class="modal-actions">
                <button class="btn-cancel">Batal</button>
                <button class="btn-confirm">Ya, Hapus</button>
            </div>
        </div>
    `;
    
    // Styling
    const style = document.createElement('style');
    style.textContent = `
        .custom-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10000;
        }
        .modal-backdrop {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            max-width: 400px;
            width: 90%;
        }
        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }
        .btn-cancel, .btn-confirm {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
        .btn-confirm {
            background: #dc3545;
            color: white;
        }
    `;
    
    document.head.appendChild(style);
    document.body.appendChild(modal);
    
    modal.querySelector('.btn-cancel').onclick = () => {
        document.body.removeChild(modal);
        document.head.removeChild(style);
    };
    
    modal.querySelector('.btn-confirm').onclick = () => {
        document.body.removeChild(modal);
        document.head.removeChild(style);
        callback();
    };
    
    modal.querySelector('.modal-backdrop').onclick = () => {
        document.body.removeChild(modal);
        document.head.removeChild(style);
    };
}

// Event listeners saat DOM loaded
document.addEventListener("DOMContentLoaded", function () {
    // Highlight baris tabel saat hover
    const rows = document.querySelectorAll("table tbody tr");
    rows.forEach(row => {
        row.addEventListener("mouseenter", () => {
            row.style.backgroundColor = "#e7f3ff";
        });
        row.addEventListener("mouseleave", () => {
            row.style.backgroundColor = "";
        });
    });
    
    // Validasi form sebelum submit
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                showToast('Periksa kembali form Anda', 'error');
            } else {
                // Set loading state untuk tombol submit
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    setButtonLoading(submitBtn, true);
                }
            }
        });
    });
    
    // Auto-format untuk input jumlah
    const jumlahInputs = document.querySelectorAll('input[name="jumlah"]');
    jumlahInputs.forEach(input => {
        formatJumlahInput(input);
    });
    
    // Set tanggal hari ini sebagai default untuk input tanggal
    const tanggalInputs = document.querySelectorAll('input[name="tanggal"]');
    tanggalInputs.forEach(input => {
        if (!input.value) {
            input.value = new Date().toISOString().split('T')[0];
        }
    });
    
    // Show success/error messages dari URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success') === 'added') {
        showToast('Transaksi berhasil ditambahkan', 'success');
    } else if (urlParams.get('success') === 'updated') {
        showToast('Transaksi berhasil diupdate', 'success');
    } else if (urlParams.get('error')) {
        showToast('Terjadi kesalahan', 'error');
    }
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.error-message, .success-message');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 300);
        }, 5000);
    });
});
