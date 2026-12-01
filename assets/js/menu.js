/**
 * Menú para vista de celular. abre y cierra el menú principal.
 */
(function () {
	var boton = document.querySelector('.pe-header__boton-menu');
	var menu = document.getElementById('pe-menu-principal');
	if (!boton || !menu) {
		return;
	}

	// Los textos vienen del HTML (traducibles desde Languages > Translations).
	var textoAbrir = boton.getAttribute('data-abrir') || 'Abrir menú';
	var textoCerrar = boton.getAttribute('data-cerrar') || 'Cerrar menú';

	function cerrar() {
		boton.setAttribute('aria-expanded', 'false');
		boton.setAttribute('aria-label', textoAbrir);
		menu.classList.remove('pe-abierto');
	}

	boton.addEventListener('click', function () {
		var abierto = boton.getAttribute('aria-expanded') === 'true';
		if (abierto) {
			cerrar();
		} else {
			boton.setAttribute('aria-expanded', 'true');
			boton.setAttribute('aria-label', textoCerrar);
			menu.classList.add('pe-abierto');
		}
	});

	// Se cierra al elegir un enlace, con la tecla Esc o al agrandar la ventana.
	menu.addEventListener('click', function (e) {
		if (e.target.closest('a')) {
			cerrar();
		}
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			cerrar();
		}
	});
	window.addEventListener('resize', function () {
		if (window.innerWidth > 960) {
			cerrar();
		}
	});
})();


/**
 * Selector de idioma: abre y cierra la lista.
 * Se cierra al hacer clic fuera, con Esc o al salir con el tabulador.
 */
(function () {
	var selector = document.querySelector('[data-pe-idiomas]');
	if (!selector) {
		return;
	}
	var boton = selector.querySelector('.pe-idiomas__boton');
	var lista = selector.querySelector('.pe-idiomas__lista');

	function abrir(si) {
		boton.setAttribute('aria-expanded', si ? 'true' : 'false');
		lista.hidden = !si;
	}

	boton.addEventListener('click', function () {
		abrir(lista.hidden);
	});
	document.addEventListener('click', function (e) {
		if (!selector.contains(e.target)) {
			abrir(false);
		}
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && !lista.hidden) {
			abrir(false);
			boton.focus();
		}
	});
	selector.addEventListener('focusout', function (e) {
		if (!selector.contains(e.relatedTarget)) {
			abrir(false);
		}
	});
})();