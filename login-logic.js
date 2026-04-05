// login-logic.js
import { auth } from './firebase-config.js';
import { signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js";

const loginForm = document.querySelector('#login-form');

loginForm.addEventListener('submit', (e) => {
    e.preventDefault();

    // Obtenemos los datos del formulario
    const userValue = document.querySelector('#usuario').value;
    const passwordValue = document.querySelector('#password').value;

    // Firebase usa correos. Si el usuario no tiene @, le ponemos el de la UPA automáticamente.
    const email = userValue.includes('@') ? userValue : `${userValue}@upa.edu.mx`;

    signInWithEmailAndPassword(auth, email, passwordValue)
        .then((userCredential) => {
            // Acceso exitoso: redirigir al index profesional
            console.log("¡Acceso correcto al sistema SQAP 2026!");
            window.location.href = 'index.html'; 
        })
        .catch((error) => {
            // Error: mostrar alerta profesional
            console.error("Error de Firebase:", error.code);
            alert("Acceso denegado: Usuario o contraseña incorrectos.");
        });
});