/* accordion - adding class to text prior to <br> in order to style accordion heading */
document.addEventListener("DOMContentLoaded", function () {
  const paragraphs = document.querySelectorAll('.aagb__accordion_title');

  paragraphs.forEach(function (paragraph) {
    const parts = paragraph.innerHTML.split(/<br\s*\/?>/);

    if (parts.length > 1) {
      const styledPart = `<span class="styled-heading">${parts[0]}</span>`;
      paragraph.innerHTML = styledPart + '<br><br>' + parts.slice(1).join('<br>');
    }
  });

});