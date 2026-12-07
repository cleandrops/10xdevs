( function () {
  var formatter = new Intl.NumberFormat( 'pl-PL', { style: 'currency', currency: 'PLN', maximumFractionDigits: 0 } );
  function quote( pages, settings ) {
    if ( ! Number.isInteger( pages ) || pages < 1 || pages > settings.maxPages ) { return null; }
    var extraPages = Math.max( 0, pages - settings.includedPages );
    return { extraPages: extraPages, extraCost: extraPages * settings.extraPagePrice, total: settings.basePrice + extraPages * settings.extraPagePrice };
  }
  document.querySelectorAll( '.prw-calculator' ).forEach( function ( card ) {
    var settings = {
      basePrice: Number( card.dataset.basePrice ),
      includedPages: Number( card.dataset.includedPages ),
      extraPagePrice: Number( card.dataset.extraPagePrice ),
      maxPages: Number( card.dataset.maxPages ),
      contactEmail: card.dataset.contactEmail
    };
    var input = card.querySelector( '.prw-page-count' );
    var error = card.querySelector( '.prw-error' );
    var base = card.querySelector( '.prw-base-price' );
    var extra = card.querySelector( '.prw-extra-price' );
    var total = card.querySelector( '.prw-total' );
    var email = card.querySelector( '.prw-email-link' );
    var copy = card.querySelector( '.prw-copy-quote' );
    var copyStatus = card.querySelector( '.prw-copy-status' );
    var decrease = card.querySelector( '.prw-decrease' );
    var increase = card.querySelector( '.prw-increase' );
    var savePages = card.querySelector( '.prw-save-pages' );
    var summary = null;
    function render() {
      var pages = Number( input.value );
      var result = input.value.trim() === '' ? null : quote( pages, settings );
      if ( savePages ) { savePages.value = result ? String( pages ) : ''; savePages.form.querySelector( 'button[type="submit"]' ).disabled = ! result; }
      decrease.disabled = !! result && pages <= 1;
      increase.disabled = !! result && pages >= settings.maxPages;
      base.textContent = formatter.format( settings.basePrice );
      if ( ! result ) {
        summary = null; copy.disabled = true; copyStatus.textContent = '';
        error.hidden = false;
        error.textContent = 'Podaj liczbę całkowitą od 1 do ' + settings.maxPages + '.';
        input.setAttribute( 'aria-invalid', 'true' );
        extra.textContent = '—'; total.textContent = '—';
        email.removeAttribute( 'href' ); email.setAttribute( 'aria-disabled', 'true' );
        return;
      }
      error.hidden = true; error.textContent = ''; input.removeAttribute( 'aria-invalid' );
      extra.textContent = formatter.format( result.extraCost );
      total.textContent = formatter.format( result.total );
      summary = 'Liczba podstron: ' + pages + '. Orientacyjna wycena: ' + formatter.format( result.total ) + '.';
      copy.disabled = ! navigator.clipboard || ! navigator.clipboard.writeText;
      copyStatus.textContent = copy.disabled ? 'Kopiowanie niedostępne w tej przeglądarce.' : '';
      email.removeAttribute( 'aria-disabled' );
      var subject = 'Zapytanie o stronę WordPress — liczba podstron: ' + pages;
      var body = 'Dzień dobry,\n\nInteresuje mnie strona WordPress z liczbą podstron: ' + pages + '.\nPakiet bazowy (' + settings.includedPages + ( settings.includedPages === 1 ? ' podstrona): ' : ' podstrony): ' ) + formatter.format( settings.basePrice ) + '.\nDodatkowe podstrony (' + result.extraPages + '): ' + formatter.format( result.extraCost ) + '.\nOrientacyjna suma: ' + formatter.format( result.total ) + '.\nProszę o kontakt i omówienie zakresu.\n\nPozdrawiam';
      email.href = 'mailto:' + settings.contactEmail + '?subject=' + encodeURIComponent( subject ) + '&body=' + encodeURIComponent( body );
    }
    copy.addEventListener( 'click', function () {
      if ( ! summary || ! navigator.clipboard || ! navigator.clipboard.writeText ) { return; }
      return navigator.clipboard.writeText( summary ).then( function () {
        copyStatus.textContent = 'Skopiowano.';
      }, function () {
        copyStatus.textContent = 'Nie udało się skopiować. Możesz użyć linku e-mail.';
      } );
    } );
    input.addEventListener( 'input', render );
    decrease.addEventListener( 'click', function () { input.value = String( Math.max( 1, Math.min( settings.maxPages, Math.trunc( Number( input.value ) - 1 ) || 1 ) ) ); render(); } );
    increase.addEventListener( 'click', function () { input.value = String( Math.max( 1, Math.min( settings.maxPages, Math.trunc( Number( input.value ) + 1 ) || 1 ) ) ); render(); } );
    render();
  } );
} )();
