// The links also open each full-size screenshot without JavaScript.
document.querySelectorAll('.showcase').forEach(gallery => {
  const links = gallery.querySelectorAll('.choices a');
  const frame = gallery.querySelector('.frame a');
  const image = frame.querySelector('img');
  const caption = gallery.querySelector('.frame p');
  links.forEach(link => {
    link.addEventListener('click', event => {
      if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button) return;
      event.preventDefault();
      if (link.hasAttribute('aria-current')) return;
      links.forEach(item => item.removeAttribute('aria-current'));
      link.setAttribute('aria-current', 'true');
      frame.href = link.href;
      image.src = link.href;
      image.alt = link.lastChild.textContent.trim();
      caption.textContent = link.dataset.summary;
      if (image.animate && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        image.animate([{opacity: .6}, {opacity: 1}], {duration: 220});
      }
    });
  });
});
