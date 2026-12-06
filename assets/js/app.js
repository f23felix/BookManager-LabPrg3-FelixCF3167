document.querySelectorAll('[data-table-search]').forEach((input) => {
  const table = document.getElementById(input.dataset.tableSearch);
  if (!table) return;
  input.addEventListener('input', () => {
    const term = input.value.trim().toLocaleLowerCase();
    table.querySelectorAll('tbody tr').forEach((row) => {
      row.hidden = !row.textContent.toLocaleLowerCase().includes(term);
    });
  });
});
