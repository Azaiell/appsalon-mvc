let paso = 1;
const pasoInicial = 1; //para acotar
const pasoFinal = 3; //también

const cita = { //aunque le vamos a meter datos, por defecto un objeto en JS funcionan como un let, así que se puede reescribir
    id: '',
    nombre: '',
    fecha: '',
    hora: '',
    servicios: []
}

document.addEventListener('DOMContentLoaded', function() {
    iniciarApp();
}); //cuando escuches que todo el DOM está cargado, haz esta función

//alert(); -> para poner mensajes de alerta de estos que tocan los huevos
function iniciarApp() {
    mostrarSeccion(); //Muestra y oculta las secciones, como hemos declarado que paso = 1, muestra servicios por defecto
    tabs(); //Cambia la sección resaltada cuando se presionan los botones de tab
    botonesPaginador(); // Agrega o quita los botones del paginador
    paginaSiguiente();
    paginaAnterior();

    consultarAPI(); //consulta la API en el backend de PHP para poder consumirla

    idCliente();
    nombreCliente(); //añade el nombre del cliente al objeto de cita
    seleccionarFecha(); //añade la fecha en el objeto
    seleccionarHora(); //añade la hora de cita en el objeto

    mostrarResumen(); //Muestra el resumen de la cita
}

function mostrarSeccion() {

    //ocultar la sección que tiene la clase de mostrar
    const seccionAnterior = document.querySelector('.mostrar');
    if(seccionAnterior) {
        seccionAnterior.classList.remove('mostrar'); //para que no se líe porque al principio ninguna la tiene
    }

    //mostrar la seccion
    const pasoSelector = `#paso-${paso}`;
    const seccion = document.querySelector(pasoSelector); //con el # seleccionamos la clase, y le metemos el entero que a estas alturas ya tiene contenido, así seccion tiene "paso-1, paso-2 o paso-3"
    seccion.classList.add('mostrar'); //agregas la clase

    //Quita la clase de actual
    const tabAnterior = document.querySelector('.actual');
    if(tabAnterior) {
        tabAnterior.classList.remove('actual');
    }

    //Resalta el tab actual
    const tab = document.querySelector(`[data-paso="${paso}"]`); //supongo que resulta otra forma de seleccionar lo mismo (?)
    tab.classList.add('actual');

}



function tabs() { //esta sólo se llama una vez, estableciendo el escuchador, pero no se llama cada vez que se hace click
    const botones = document.querySelectorAll('.tabs button'); //seleccionamos todos los que tengan esa clase y etiqueta y los metemos en la variable botones
    
    //como hemos usado queryselectorall no se puede usar addeventlistener
    botones.forEach( boton => { //pero con un forEach sí porque itera (siempre que quieras añadirle lo mismo, pero siempre querrás porque si no para qué los has seleccionado todos?)
        boton.addEventListener('click', function(e) { //e resulta el evento que se registra, el click!
            paso = parseInt(e.target.dataset.paso) //como hemos creado nuestro propio atributo, con dataset dentro de target dentro de e se puede acceder, 1 2 o 3, parseint para convertirlo en un entero porque ahora mismo resulta un string, metemos ese entero en la variable paso
            mostrarSeccion();
            botonesPaginador(); //para que cambien con los clicks
        })
    })
}

function botonesPaginador() {
    const paginaSiguiente = document.querySelector('#siguiente'); //porque el # seleccionar por id cuando no resulta un template string
    const paginaAnterior = document.querySelector('#anterior');

    if(paso === 1) {
        paginaAnterior.classList.add('ocultar');
        paginaSiguiente.classList.remove('ocultar');
    } else if(paso === 3) {
        paginaAnterior.classList.remove('ocultar');
        paginaSiguiente.classList.add('ocultar');

        mostrarResumen();
    } else if(paso === 2) {
        paginaAnterior.classList.remove('ocultar');
        paginaSiguiente.classList.remove('ocultar');
    }

    mostrarSeccion();
}

function paginaAnterior() {
    const paginaAnterior = document.querySelector('#anterior');

    paginaAnterior.addEventListener('click', function() {

        if(paso <= pasoInicial) return;

        paso--; //para que le reste 1 a paso

        botonesPaginador();
    })
}

function paginaSiguiente() {
    const paginaSiguiente = document.querySelector('#siguiente');

    paginaSiguiente.addEventListener('click', function() {

        if(paso >= pasoFinal) return;

        paso++; //para que le reste 1 a paso

        botonesPaginador();
    })
}

async function consultarAPI() { //async porque no sabemos cuánto va a tardar en hacer la consulta, a lo mejor resulta una DB de 5000 registros, esto hace que se ejecuten las demás mientras esta se está haciendo


    //Resumen: con el controlador de la API traemos la info de la DB, la metemos en la URL de api/servicios con el echo json_encode y lo convertimos a json, traemos aquí la url con el try, la consumimos con fetch, y le decimos que resulta un json, y así lo tenemos aquí en la variable

    try { //intenta, try catch se usa sólo en partes críticas porque consume memoria
        const url = `${location.origin}/api/servicios`; //creamos la constante con la url que se va a consumir, al meterle la variable esta detecta dónde está el hosting, esté donde esté
        const resultado = await fetch(url); //fetch se encarga de consumir, el await para que se espere a que esté todo cargado, await sólo funciona con async, async hay que ponerle algún await, ahora nada de lo que haya después se va a llamar hasta que termine de consumir
        const servicios = await resultado.json(); //.json() resulta uno de los métodos que se pueden usar con fetch, ahora va a traer la información como un json y ya lo tenemos en el JS en la variable servicios
        mostrarServicios(servicios);
    } catch (error) { //si no puedes, me dices qué pasa, y el resto de la app sigue funcionando

    }

}

function mostrarServicios(servicios) { //ahora cogemos servicios
    servicios.forEach( servicio => { //iteramos
        const { id, nombre, precio} = servicio; //y asociamos una variable a cada columna y además extrae el valor de cada una

        const nombreServicio = document.createElement('P'); //ojo que podemos crear cosas dinámicamente
        nombreServicio.classList.add('nombre-servicio');
        nombreServicio.textContent = nombre;

        const precioServicio = document.createElement('P'); //ojo que podemos crear cosas dinámicamente
        precioServicio.classList.add('precio-servicio');
        precioServicio.textContent = `$${precio}`; //ahora tenemos todo en la consola como HTML con su clase y todo
        
        const servicioDiv = document.createElement('DIV');
        servicioDiv.classList.add('servicio');
        servicioDiv.dataset.idServicio = id; //le generamos un atributo, en este caso un id y le asigna el valor y todo
        servicioDiv.onclick = function() {
            seleccionarServicio(servicio);
        } //le asociamos un evento: metemos una función que se ejecuta cuando se le da click no hace falta ponerle () y de hecho, si lo ponemos aquí y le pasamos servicio, itera por el forEach, así que hay que hacerlo de otra manera, con un callback (al meterlo en una función no lo hace, porque sólo le asocia la función, no la llama hasta que no se le hace click)

        servicioDiv.appendChild(nombreServicio); //ahora los div tienen su párrafo equivalente
        servicioDiv.appendChild(precioServicio); //y el precio

        //recordamos que en la vista index de cita tenemos un div con el id servicios, ahí vamos a inyectar esto:
        document.querySelector('#servicios').appendChild(servicioDiv);
    });
}

function seleccionarServicio(servicio) {
    const { id } = servicio;
    const { servicios } = cita; //extraigo servicios del array de arriba

    //seleccionar el elemento al que se le da click (recordamos que el click está en la función de arriba, aquí lo que hacemos resulta que ese elemento se seleccione cuando se le da click)
    const divServicio = document.querySelector(`[data-id-servicio="${id}"]`);

    //Comprobar si un servicio ya se ha agregado o quitarlo
    if(servicios.some( agregado => agregado.id === id )) { //some lo que hace resulta iterar y y ejecutar una función por cada elemento, le metemos agregado, que resulta cada uno de los elementos que se están iterando, y una función que compara agregado.id con el id del array, por eso puede dar true o false, agregado se está creando ahí mismo
        //si da true, eliminamos al hacer click de nuevo
        cita.servicios = servicios.filter( agregado => agregado.id !== id ); //filter crea un nuevo array con los elementos que dan true, por eso le ponemos !==, para que se queden los que no coinciden
        divServicio.classList.remove('seleccionado');
    } else { //si da false, lo agregamos
        cita.servicios = [...servicios, servicio]; //copia servicios y le agrega servicio, los ... resulta para que no cree un array vacío extra
        divServicio.classList.add('seleccionado');
    }
}

function idCliente() {
    cita.id = document.querySelector('#id').value
}

function nombreCliente() {
    const nombre = document.querySelector('#nombre').value; //lo que en HTML resulta un atributo, para JS resulta un objeto, así que se puede acceder a él con un .
    cita.nombre = nombre; //lo metemos en el array, esto se puede hacer con una sola línea, pero así se ve más claro, esta función la llamamos al principio porque el nombre siempre va a resultar el mismo, ya que para llegar aquí hay que logearse

}

function seleccionarFecha() {
    const inputFecha = document.querySelector('#fecha'); //input porque ocurre cuando el valor del campo o el input cambia
    inputFecha.addEventListener('input', function(e) { //el tema ahora resulta que hay que hacer que no se puedan seleccionar ciertas fechas, por eso no vale con replicar lo de nombre, el objeto date de JS da mucha info, entre ellos UTCDay(), que da un número según el día de la semana
        const dia = new Date(e.target.value).getUTCDay(); //e.target para acceder al target del input, a su value y decirle que nos diga el día de la semana (y se instancia con el objeto Date que viene por defecto en JS) ojo que viene en inglés

        if( [6, 0].includes(dia) ) { //le meto los valores de sábado y domingo y le digo que compruebe si están en la variable día, si lo están
            e.target.value = ''; //vacía el input
            mostrarAlerta('Fines de semana no permitidos', 'error', 'formulario');
        } else { //si resulta cualquier otro
            cita.fecha = e.target.value; //la metemos en el array
        }
        
    });
}

function seleccionarHora() {
    const inputHora = document.querySelector('#hora');
    inputHora.addEventListener('input', function(e) {
        

        const horaCita = e.target.value;
        const hora = horaCita.split(":")[0]; //DIVIDE un string, ahora hora tiene dos strings con las horas y los minutos, si le pongo [0], accedo a la hora, si le pongo [1], a los minutos (porque resulta como un array?)
        if(hora < 10 || hora > 18) {
            e.target.value = '';
            mostrarAlerta('Hora No Válida', 'error', 'formulario');
        } else {
            cita.hora = e.target.value;
        }
    });
}

function mostrarAlerta(mensaje, tipo, elemento, desaparece = true) {
    
    const alertaPrevia = document.querySelector('.alerta'); //podemos seleccioanr la alerta si ya existe, claro, si no esto da un null
    if(alertaPrevia) {
        alertaPrevia.remove();
    } //si la hay, paras
    
    const alerta = document.createElement('DIV');
    alerta.textContent = mensaje;
    alerta.classList.add('alerta');
    alerta.classList.add(tipo);

    const referencia = document.querySelector(elemento);
    referencia.appendChild(alerta);

    if(desaparece) {
        setTimeout(() => { //hace algo después de un tiempo
        alerta.remove();
        }, 3000);
    }
}

function mostrarResumen() { //lo metemos en el click de la navegación porque si no, no se llama, y además así se llama cada vez que el usuario vuelva a la sección resumen, también cuando le des click a siguiente, así que sólo se mete en el paginador, porque la función del paginador ya se llama en tabs
    const resumen = document.querySelector('.contenido-resumen');

    //Limpiar el contenido de resumen
    while(resumen.firstChild) {
        resumen.removeChild(resumen.firstChild); //quita todo de .contenido-resumen cada vez que se llama al método, entonces si vas sin los datos, muestra la alerta por el código que hay abajo, si vas con los datos bien puestos, ya no muestra la alarta porque no se cumple la condición de abajo, entrando en el else, pero con la página vacía
    }

    //Validar la información
    if(Object.values(cita).includes('') || cita.servicios.length === 0 ) { //esto itera todos los valores del objeto y le decimos que si incluye uno vacío devuelva true, el .length resulta para que compruebe si el array servicios está vacío
        mostrarAlerta('Faltan Datos o Servicios', 'error', '.contenido-resumen', desaparece = false);

        return; //detiene lo que hay después
    }

    // formatear el div de resumen -> para que esto se ejecute, hace falta pasar el if de antes, así que si no se cumple el if, llegamos aquí, por lo tanto, tenemos todos los datos
    const { nombre, fecha, hora, servicios } = cita; //extraemos todo

    //Heading para servicios resumen
    const headingServicios = document.createElement('H3');
    headingServicios.textContent = 'Resumen de Servicios';
    resumen.appendChild(headingServicios);

    //Iterando
    servicios.forEach(servicio => {
        const { id, precio, nombre} = servicio;
        const contenedorServicio = document.createElement('DIV');
        contenedorServicio.classList.add('contenedor-servicio');

        const textoServicio = document.createElement('P');
        textoServicio.textContent = nombre;

        const precioServicio = document.createElement('P');
        precioServicio.innerHTML = `<span>Precio:</span> $${precio}`;

        contenedorServicio.appendChild(textoServicio);
        contenedorServicio.appendChild(precioServicio);

        resumen.appendChild(contenedorServicio);
    })
    //Heading para cita
    const headingCita = document.createElement('H3');
    headingCita.textContent = 'Resumen de la Cita';
    resumen.appendChild(headingServicios);


    const nombreCliente = document.createElement('P');
    nombreCliente.innerHTML = `<span>Nombre:</span> ${nombre}`; //innerHTML aquí está asignando el valor al párrafo

    //Formatear la fecha para castellano
    const fechaObj = new Date(fecha); //hace falta instanciar la fecha otra vez
    const mes = fechaObj.getMonth();
    const dia = fechaObj.getDate();
    const año = fechaObj.getFullYear();

    const fechaUTC = new Date( Date.UTC(año, mes, dia));

    const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }; //así muestra el día por escrito y el año completo y el mes por escrito y el número de día de mes
    const fechaFormateada = fechaUTC.toLocaleDateString('es-ES', opciones); //es-ES para reiniciar el idioma de la fecha a castellano, se pueden encontrar esto en la wikipedia por ejemplo

    const fechaCita = document.createElement('P');
    fechaCita.innerHTML = `<span>Fecha:</span> ${fechaFormateada}`; //esto sólo cambie el aspecto, el dato del objeto no se toca ni lo toca esta forma de hacerlo, NO LO TOQUES

    const horaCita = document.createElement('P');
    horaCita.innerHTML = `<span>Hora:</span> ${hora}`;

    //Boton para Crear una cita
    const botonReservar = document.createElement('BUTTON');
    botonReservar.classList.add('boton');
    botonReservar.textContent = 'Reservar Cita';
    botonReservar.onclick = reservarCita; //no necesita callback

    resumen.appendChild(nombreCliente);
    resumen.appendChild(fechaCita);
    resumen.appendChild(horaCita);

    resumen.appendChild(botonReservar);
}

async function reservarCita() { //no necesita callback porque el objeto está aquí

    const { id, nombre, fecha, hora, servicios } = cita;

    const idServicios = servicios.map( servicio => servicio.id); //ForEach sólo itera, map coloca en la variable las coincidencias, sólo necesitamos el idServicios para la tabla citasservicios, así que s´lo hace falta sacar el id de servicios (servicio => servicio.id) le aplica la función del map a cada servicio.id, ya lo entiendo

    const datos = new FormData(); //esto resulta como el submit
    datos.append('usuarioId', id); //append agrega datos al formdata, el tema resulta que cuando se ejecute esta función, en el consolelog no se pueden ver los datos que se están metiendo en el objeto, pero: si lo que pones en el console.log( resulta un array con ...), lo copia en un array
    datos.append('fecha', fecha); 
    datos.append('hora', hora); 
    datos.append('servicios', idServicios); 

    try {
        //ahora hay que enviarlo al servidor/la API que hemos creado, hay que enviarlo ahí porque el navegador no puede escribir en la DB ni llamar al modelo de PHP, así que se usa thunder client o postman
        //Petición hacia la api
        const url = `${location.origin}/api/citas`; //aunque no se pueda enviar así, vale igual, esto decide a dónde se envía, y como se usa esa URL, el index la ejecuta al mismo tiempo, por eso se ejecuta la función guardar sin necesidad de crearla aquí y liarse, porque esa resulta de php

        const respuesta = await fetch(url, { //aquí se envía y se indica qué tipo de petición resulta, así como los datos que tiene, etc, await hace que la variable contenga los datos en memoria con la variable declarada, además no hace falta convertirlo a JSON para enviarlo porque FormData ya está en un formato que puede leer, esto evita convertir a JSON para enviar de JS al servidor, lo envía directamente al servidor
            method: 'POST',
            body: datos //FormData y fetch no están conectados, así que el POST ahora mismo se envía vacío (y mucho menos se guarda aún), con el body se envían a fetch
        }); //objeto de configuraciones opcional, pero obligatorio para tipo post, ahora le decimos al controlador de la API lo que tiene que buscar y ejecutar, porque el navegador no lo sabe

        const resultado = await respuesta.json(); //método del prototype de JS (librería acoplada nativa)

        if(resultado.resultado) { //el segundo resultado viene del método guardar
            Swal.fire({ //llama a fire() del objeto Swal, del script de sweetalert que crea un promise
                icon: 'success',
                title: 'Cita Creada', //esto resulta un objeto de JS, recordamos
                text: 'Tu cita fue creada correctamente',
                //footer: '<a href="#">Why do I have this issue?</a>' quitamos el footer
                button: 'OK'
            }).then( () => { //la promise se cumple y entonces...  
                setTimeout(() => {
                    window.location.reload(); //recarga la página, then() necesita un callback, igual que forEach
                }, 3000);           
            })
        }; 
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Hubo un error al guardar la cita',
            //footer: '<a href="#">Why do I have this issue?</a>'
        });
    }

    //ahora hay que enviarlo al servidor/la API que hemos creado, hay que enviarlo ahí porque el navegador no puede escribir en la DB ni llamar al modelo de PHP, así que se usa thunder client o postman
    //Petición hacia la api
    const url = 'http://localhost:3000/api/citas'; //aunque no se pueda enviar así, vale igual, esto decide a dónde se envía, y como se usa esa URL, el index la ejecuta al mismo tiempo, por eso se ejecuta la función guardar sin necesidad de crearla aquí y liarse, porque esa resulta de php

    const respuesta = await fetch(url, { //aquí se envía y se indica qué tipo de petición resulta, así como los datos que tiene, etc, await hace que la variable contenga los datos en memoria con la variable declarada, además no hace falta convertirlo a JSON para enviarlo porque FormData ya está en un formato que puede leer, esto evita convertir a JSON para enviar de JS al servidor, lo envía directamente al servidor
        method: 'POST',
        body: datos //FormData y fetch no están conectados, así que el POST ahora mismo se envía vacío (y mucho menos se guarda aún), con el body se envían a fetch
    }); //objeto de configuraciones opcional, pero obligatorio para tipo post, ahora le decimos al controlador de la API lo que tiene que buscar y ejecutar, porque el navegador no lo sabe

    const resultado = await respuesta.json(); //método del prototype de JS (librería acoplada nativa)

    if(resultado.resultado) { //el segundo viene del método guardar
        Swal.fire({ //llama a fire() del objeto Swal, del script de sweetalert que crea un promise
            icon: 'success',
            title: 'Cita Creada', //esto resulta un objeto de JS, recordamos
            text: 'Tu cita fue creada correctamente',
            //footer: '<a href="#">Why do I have this issue?</a>' quitamos el footer
            button: 'OK'
        }).then( () => { //la promise se cumple y entonces...
            window.location.reload(); //recarga la página, then() necesita un callback, igual que forEach
        })
    };

    //Ahora falta guardar la información en la tabla CitasServicios (que recordamos que cumple con los modelos de normalización añadiendo un registro de servicio por celda aunque tenga el mismo id de cliente) -> nuevo modelo

}