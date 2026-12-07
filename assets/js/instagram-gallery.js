document.querySelectorAll('.instagram-journey__image img').forEach(function (image) {
  function removeBrokenPost() {
    var section = image.closest('.instagram-journey');
    var card = image.closest('.instagram-journey__post');
    if (card) card.remove();
    if (section && !section.querySelector('.instagram-journey__post')) section.remove();
  }
  image.addEventListener('error', removeBrokenPost);
  if (image.complete && image.naturalWidth === 0) removeBrokenPost();
});
