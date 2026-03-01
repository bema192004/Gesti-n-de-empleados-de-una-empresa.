function validarFormulario(){

    // obtener campos
    let nombre = document.querySelector("input[name='nombre']");
    let apellido = document.querySelector("input[name='apellido']");
    let email = document.querySelector("input[name='email']");
    let salario = document.querySelector("input[name='salario']");

    // validar nombre
    if(nombre && nombre.value.trim() === ""){
        alert("El nombre es obligatorio");
        nombre.focus();
        return false;
    }

    // validar apellido
    if(apellido && apellido.value.trim() === ""){
        alert("El apellido es obligatorio");
        apellido.focus();
        return false;
    }

    // validar email
    if(email && email.value.trim() === ""){
        alert("El email es obligatorio");
        email.focus();
        return false;
    }

    // validar salario (solo si existe el campo)
    if(salario){

        let valorSalario = parseFloat(salario.value);

        if(salario.value.trim() === ""){
            alert("El salario es obligatorio");
            salario.focus();
            return false;
        }

        if(isNaN(valorSalario)){
            alert("El salario debe ser un número válido");
            salario.focus();
            return false;
        }

        if(valorSalario <= 0){
            alert("El salario debe ser mayor a 0");
            salario.focus();
            return false;
        }

    }

    return true;
}