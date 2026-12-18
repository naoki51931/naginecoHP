document.querySelectorAll('.apps-filters button').forEach((button) => {
  button.addEventListener('click', () => {
    const selected = button.dataset.os;
    document.querySelectorAll('.apps-filters button').forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
    let visible = 0;
    document.querySelectorAll('.app-card').forEach((card) => {
      const show = selected === 'すべて' || card.dataset.os.split(' ').includes(selected);
      card.hidden = !show;
      if (show) visible += 1;
    });
    const empty = document.querySelector('.apps-empty');
    if (empty) empty.hidden = visible !== 0;
  });
});
