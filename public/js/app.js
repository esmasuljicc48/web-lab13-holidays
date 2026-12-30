// The page only talks to OUR backend (api/...). The backend talks to the public API.
function showHolidays() {
  $('#result').text('Loading…');
  $.ajax({
    url: 'api/holidays.php',
    data: { country: $('#country').val(), year: $('#year').val() },
    dataType: 'json'
  })
    .done(function (data) {
      const list = $('<ul class="list-group list-group-flush">');
      data.holidays.forEach(function (h) {
        const row = $('<li class="list-group-item px-0">').append(
          $('<strong>').text(h.localName),
          $('<div class="text-muted small">').text(h.weekday + ', ' + h.date + ' · ' + h.name)
        );
        if (h.regional) {
          row.append($('<span class="badge text-bg-secondary">').text('only in some regions'));
        }
        list.append(row);
      });
      $('#result').empty().append(
        $('<h2 class="h5">').text(data.country + ' ' + data.year + ': ' + data.count + ' entries'),
        list
      );
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#load').on('click', showHolidays);
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showHolidays();
});
