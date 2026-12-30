// The page only talks to OUR backend (api/...). The backend talks to the public API.
function showMeals() {
  const name = $('#name').val();
  $('#result').text('Loading…');
  $.ajax({ url: 'api/meals.php', data: { name: name }, dataType: 'json' })
    .done(function (meals) {
      $('#result').empty();
      if (meals.length === 0) {
        $('#result').text('No meals found.');
      }
      meals.forEach(function (m) {
        $('#result').append($('<div class="card card-body mb-3">').append(
          $('<h2 class="h4">').text(m.name),
          $('<p>').text(m.category + ' · ' + m.area),
          m.image ? $('<img class="img-fluid rounded">').attr({ src: m.image, alt: m.name }) : null
        ));
      });
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger">').text(msg));
    });
}

$(function () {
  $('#load').on('click', showMeals);
  $('#name').on('keydown', function (e) { if (e.key === 'Enter') showMeals(); });
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showMeals();
});
