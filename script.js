//Menu desplegable
function abrirMenu(){
        let menu = document.getElementById("menu");
        if(menu.style.left === "0px"){
        menu.style.left = "-250px";
    }else{
        menu.style.left = "0px";
    }
    }
    function abrirMenu(){
        let menu = document.getElementById("menu");
        let boton = document.querySelector(".menu-btn");
        if(menu.style.left === "0px"){
            menu.style.left = "-250px";
            boton.style.display = "flex";
        }else{
            menu.style.left = "0px";
            boton.style.display = "none";
        }
    }
    function cerrarMenu(){
        document.getElementById("menu").style.left = "-250px";
        document.querySelector(".menu-btn").style.display = "flex";
    }
    
//Modo oscuro
    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
    }
    if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark-mode');

//Reloj digital
function actualizarReloj(){/*No recibe parametro por que no tiene nada dentro del parentesis*/
    const ahora = new Date();/*El date toma la hora del sistema con todo y fecha*/
    let horas = ahora.getHours().toString().padStart(2, '0');/*Variable de tipo privado que va a contener la hora del sistema*/
    /*el padStart va a tomar los dos digitos, va a rellenar a la izquierda con un cero*/
    let minutos = ahora.getMinutes().toString().padStart(2, '0');/*variable que toma los minutos del sistema y los pone en el cuadro*/
    let segundos = ahora.getSeconds().toString().padStart(2, '0');/*variable que toma los segundos del sistema y los pone en el cuadro*/

    const reloj = document.getElementById('reloj'); /*sirve para escoger un elemento del html*/
    reloj.textContent = `${horas}:${minutos}:${segundos}`; /*sirve para actualizar la horas, minutos y segundos*/
}

//Actualizar cada segundo
setInterval(actualizarReloj, 1000);

//Mostrar hora al cargar la pagina
actualizarReloj();