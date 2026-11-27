window.safeLinkClick = function (event) {
  event.preventDefault();
  document.body.dataset.safeLinkClicked = '1';
  window.open(document.body.dataset.linkBase + '?id=' + document.body.dataset.scenarioId, '_blank', 'noopener,noreferrer');
};
