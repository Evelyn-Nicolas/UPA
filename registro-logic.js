// registro-logic.js
import { db } from './firebase-config.js';
import { collection, addDoc, serverTimestamp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

const formRegistro = document.querySelector('#formRegistro');

formRegistro.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Recolectar datos del formulario
    const formData = new FormData(formRegistro);
    
    const datosInscripcion = {
        nombre: formData.get('nombre'),
        apellido_paterno: formData.get('paterno'),
        apellido_materno: formData.get('materno') || "",
        matricula: formData.get('matricula'),
        correo: formData.get('correo'),
        telefono: formData.get('telefono') || "",
        carrera: formData.get('carrera'),
        taller: formData.get('taller'),
        horario: formData.get('horario'),
        fecha_registro: serverTimestamp(),
        estatus: "Inscrito"
    };

    try {
        // Enviar a la colección "inscripciones" en Firebase
        const docRef = await addDoc(collection(db, "inscripciones"), datosInscripcion);
        
        console.log("Registro guardado con ID: ", docRef.id);
        alert(`¡Registro exitoso! Te has inscrito correctamente al taller de ${datosInscripcion.taller.toUpperCase()}.`);
        
        // Volver al inicio después de registrar
        window.location.href = 'index.html'; 

    } catch (error) {
        console.error("Error al registrar en Firebase:", error);
        alert("Hubo un error al procesar tu registro en el sistema SQAP. Intenta de nuevo.");
    }
});