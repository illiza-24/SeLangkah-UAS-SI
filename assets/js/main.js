// ===== NAVBAR SCROLL EFFECT =====
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.boxShadow = '0 4px 20px rgba(27, 67, 50, 0.15)';
    } else {
        navbar.style.boxShadow = 'none';
    }
});

// ===== FILTER KATEGORI =====
function filterKategori(slug) {
    const pills = document.querySelectorAll('.pill');
    pills.forEach(p => p.classList.remove('active'));
    event.target.closest('.pill').classList.add('active');

    const cards = document.querySelectorAll('.dest-card-wrapper');
    cards.forEach(card => {
        if (slug === 'semua' || card.dataset.kategori === slug) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// ===== SHARE DESTINASI =====
function shareDestiasi(nama, url) {
    if (navigator.share) {
        navigator.share({
            title: nama + ' - SeLangkah',
            text: 'Temukan hidden gem ini di SeLangkah!',
            url: url
        });
    } else {
        navigator.clipboard.writeText(url).then(() => {
            showToast('Link berhasil disalin!');
        });
    }
}

// ===== TOAST NOTIFICATION =====
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast-notif';
    toast.innerHTML = `<i class="fas fa-check-circle me-2"></i>${message}`;
    toast.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #1B4332;
        color: white;
        padding: 14px 24px;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        font-weight: 500;
        z-index: 9999;
        box-shadow: 0 8px 30px rgba(27,67,50,0.3);
        animation: slideIn 0.3s ease;
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// ===== SIMPAN FAVORIT =====
function simpanFavorit(destinasiId, btn) {
    fetch('/selangkah/includes/favorit_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ destinasi_id: destinasiId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'saved') {
            btn.innerHTML = '<i class="fas fa-heart"></i>';
            btn.style.color = '#EF4444';
            showToast('Destinasi disimpan ke favorit!');
        } else if (data.status === 'removed') {
            btn.innerHTML = '<i class="far fa-heart"></i>';
            btn.style.color = '';
            showToast('Destinasi dihapus dari favorit!');
        } else if (data.status === 'login_required') {
            window.location.href = '/selangkah/pages/login.php';
        }
    });
}

// ===== SEARCH FORM =====
const searchForm = document.getElementById('searchForm');
if (searchForm) {
    searchForm.addEventListener('submit', function(e) {
        const input = this.querySelector('input[name="q"]');
        if (!input.value.trim()) {
            e.preventDefault();
            input.focus();
        }
    });
}

// ===== ANIMATION ON SCROLL =====
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.dest-card-wrapper').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    observer.observe(card);
});

// ===== TYPEWRITER EFFECT =====
function typeWriter(element, text, speed = 15) {
    let i = 0;
    element.innerHTML = '';
    function type() {
        if (i < text.length) {
            element.innerHTML += text.charAt(i);
            i++;
            setTimeout(type, speed);
        }
    }
    type();
}