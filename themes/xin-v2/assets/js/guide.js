(() => {
  const box = document.querySelector('.xi-guide-search');
  if (!box) return;
  const input = box.querySelector('input');
  const sections = document.querySelectorAll('.xi-guide-layout section');
  const empty = document.querySelector('.xi-guide-layout [role=status]');
  const clean = text => text.trim().toLocaleLowerCase().replace(/ё/g, 'е');
  function filter() {
    const query = clean(input.value);
    let count = 0;
    for (const section of sections) {
      const match = clean(section.querySelector('h2').textContent).includes(query);
      let hits = 0;
      for (const item of section.querySelectorAll('details')) {
        item.hidden = !match && !clean(item.textContent).includes(query);
        if (!item.hidden) hits++;
      }
      section.hidden = !hits;
      count += hits;
    }
    empty.hidden = count > 0;
  }
  input.addEventListener('input', filter);
  document.querySelectorAll('.xi-guide-layout nav a').forEach(link => link.addEventListener('click', () => {
    input.value = '';
    filter();
  }));
  box.hidden = false;
  filter();
})();
