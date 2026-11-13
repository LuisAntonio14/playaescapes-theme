/**
 * Menú para celular: abre y cierra el menú principal con el botón ☰.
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