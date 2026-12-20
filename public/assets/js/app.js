(() => {
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('./sw.js', {scope: './'}).catch(() => {});
    }, {once: true});
  }
  document.querySelectorAll('img[loading="lazy"]').forEach(img => {
    img.addEventListener('error', () => img.classList.add('image-error'), {once: true});
  });
})();
