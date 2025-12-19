

//====> Este de aca es para hacer funcionar el ojo de mostrar las contrasenas
function funcion_ojo() {
    const campo_contrasena = document.getElementById('campo_contrasena');
    const ojo = document.querySelector('.ojo_campo_contrasena');

    //Se compara si el campo de contrasena es de tipo password, lo convertira a texto y cambiara el ojo
    if (campo_contrasena.type === 'password') {
        campo_contrasena.type = 'text';
        ojo.textContent = '👁️‍🗨️';
        
    //Lo contrario, lo regresara a como estaba
    } else {
        campo_contrasena.type = 'password';
        ojo.textContent = '👁️';
    }
}
