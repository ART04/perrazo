// Función para cargar contenido dinámico sin afectar header y footer
function cargarContenido(pagina) {
	// Detectar si estamos en la página principal
	let enIndex =
		window.location.pathname.includes("index.html") ||
		window.location.pathname === "/";

	if (pagina === "inicio.html" || pagina === "index.html") {
		if (!enIndex) {
			// Si NO estamos en index.html, redirige completamente a la página principal
			window.location.href = "index.html";
		} else {
			// Si ya estamos en index.html, simplemente carga el contenido de inicio sin recargar la página
			$("#contenido-dinamico").fadeOut(200, function () {
				$("#contenido-dinamico").load("inicio.html main", function () {
					$("#contenido-dinamico").fadeIn(200);
				});
			});
		}
	} else {
		// Cargar solo el contenido dentro del `main` sin recargar la página
		$("#contenido-dinamico").fadeOut(200, function () {
			$("#contenido-dinamico").load(pagina + " main", function () {
				$("#contenido-dinamico").fadeIn(200);
			});
		});
	}
}

// Cargar automáticamente la página de inicio sin tocar el header ni footer
$(document).ready(function () {
	if (
		window.location.pathname.includes("index.html") ||
		window.location.pathname === "/"
	) {
		cargarContenido("inicio.html");
	}
});


