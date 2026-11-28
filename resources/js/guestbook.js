
import Swal from 'sweetalert2';

export function initializeGuestbook() {

    const flash = document.getElementById('flash-message');

    const form = document.getElementById('guestbook-form');

    const submitButton = document.getElementById('guestbook-submit');

    // Menampilkan notifikasi session Laravel.
    if (flash && flash.dataset.message) {

        const type = flash.dataset.type;

        if (type === 'success') {

            Swal.fire({
                icon: 'success',
                title: 'Terima Kasih!',
                text: flash.dataset.message,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#123b30'
            });

        } else if (type === 'error') {

            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: flash.dataset.message,
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#123b30'
            });

        }

    }

    // Feedback ketika form dikirim.
    if (form && submitButton) {

        form.addEventListener('submit', () => {

            submitButton.disabled = true;

            submitButton.innerHTML = 'Mengirim Ucapan...';

        });

    }

}
