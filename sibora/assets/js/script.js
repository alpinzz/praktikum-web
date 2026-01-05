// -------------------------------------------------
// DOM Utilities
// -------------------------------------------------
const qs = (selector) => document.querySelector(selector);
const qsa = (selector) => Array.from(document.querySelectorAll(selector));

// -------------------------------------------------
// Search filter for daftar_ruangan.php
// -------------------------------------------------
const searchInput = qs("#searchRuangan");
if (searchInput) {
  searchInput.addEventListener("input", (event) => {
    const term = event.target.value.toLowerCase();
    qsa(".table-ruangan tbody tr").forEach((row) => {
      const nameCell = row.querySelector("td");
      if (!nameCell) return;
      const matches = nameCell.textContent.toLowerCase().includes(term);
      row.style.display = matches ? "" : "none";
    });
  });
}

// -------------------------------------------------
// Booking form validation
// -------------------------------------------------
const bookingForm = qs("#bookingForm");
if (bookingForm) {
  bookingForm.addEventListener("submit", (event) => {
    const isValid = Array.from(bookingForm.elements).every((field) => {
      if (field.hasAttribute("required")) {
        return field.value.trim() !== "";
      }
      return true;
    });

    if (!isValid) {
      event.preventDefault();
      alert("Lengkapi semua field sebelum mengirim formulir.");
    }
  });
}
