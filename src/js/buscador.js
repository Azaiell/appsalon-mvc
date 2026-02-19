document.addEventListener('DOMContentLoaded', function() {
    iniciarApp();
});

function iniciarApp() {
    buscarPorFecha();
}

function buscarPorFecha() {
    const fechaInput = document.querySelector('#fecha');
    fechaInput.addEventListener('input', function(e) { //pasamos el evento que está escuchando a la función
        const fechaSeleccionada = e.target.value; //para acceder al valor en el que está el usuario

        window.location = `?fehca=${fechaSeleccionada}`; //enviamos mediante querystring la fecha que ha seleccionado a la url para poder mandarla mediante get, no refresca la página entera porque no estamos cambiando la URL base, sólo añadiendo
    });
}