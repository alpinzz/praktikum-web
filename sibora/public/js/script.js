// Scroll otomatis ke section booking saat tombol "Booking Sekarang" diklik
document.addEventListener("DOMContentLoaded", function () {
  // Handle scroll to booking section (if needed)
  // Navigation sudah ditangani oleh browser secara default

  // Validasi form booking
  const bookingForm = document.getElementById("booking-form");
  if (bookingForm) {
    bookingForm.addEventListener("submit", function (e) {
      const jamMulai = document.getElementById("jam_mulai").value;
      const jamSelesai = document.getElementById("jam_selesai").value;
      const tanggal = document.getElementById("tanggal").value;

      // Validasi jam
      if (jamMulai && jamSelesai) {
        if (jamMulai >= jamSelesai) {
          e.preventDefault();
          alert("Jam mulai harus lebih kecil dari jam selesai!");
          return false;
        }
      }

      // Validasi tanggal tidak boleh di masa lalu
      if (tanggal) {
        const today = new Date();
        const selectedDate = new Date(tanggal);
        today.setHours(0, 0, 0, 0);
        selectedDate.setHours(0, 0, 0, 0);

        if (selectedDate < today) {
          e.preventDefault();
          alert("Tanggal tidak boleh di masa lalu!");
          return false;
        }
      }
    });
  }

  // Auto-hide success alert
  const successAlert = document.getElementById("success-alert");
  if (successAlert) {
    setTimeout(function () {
      successAlert.style.transition = "opacity 0.5s";
      successAlert.style.opacity = "0";
      setTimeout(function () {
        successAlert.style.display = "none";
      }, 500);
    }, 5000);
  }

  // Set minimum date untuk input tanggal
  const tanggalInput = document.getElementById("tanggal");
  if (tanggalInput && !tanggalInput.getAttribute("min")) {
    const today = new Date().toISOString().split("T")[0];
    tanggalInput.setAttribute("min", today);
  }

  // Real-time status update (optional - bisa ditambahkan AJAX untuk update real-time)
  // Untuk sekarang, status diambil dari database saat page load
});

// Fungsi untuk menampilkan notifikasi pop-up
function showNotification(message, type = "success") {
  const notification = document.createElement("div");
  notification.className = `alert alert-${type}`;
  notification.style.position = "fixed";
  notification.style.top = "20px";
  notification.style.right = "20px";
  notification.style.zIndex = "9999";
  notification.style.minWidth = "300px";
  notification.style.boxShadow = "0 4px 6px rgba(0, 0, 0, 0.1)";
  notification.textContent = message;

  document.body.appendChild(notification);

  setTimeout(function () {
    notification.style.transition = "opacity 0.5s";
    notification.style.opacity = "0";
    setTimeout(function () {
      notification.remove();
    }, 500);
  }, 3000);
}
