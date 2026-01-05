const filterInput = document.getElementById("filter");
const tableBody = document.getElementById("tableBody");

filterInput.addEventListener("input", () => {
  const filter = filterInput.value.toLowerCase();
  const rows = tableBody.getElementsByTagName("tr");
  Array.from(rows).forEach((row) => {
    const nameCell = row.getElementsByTagName("td")[0];
    if (!nameCell) return;
    const text = nameCell.textContent.toLowerCase();
    row.style.display = text.indexOf(filter) > -1 ? "" : "none";
  });
});
