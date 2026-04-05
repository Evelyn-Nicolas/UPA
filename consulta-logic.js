// consulta-logic.js
import { db } from './firebase-config.js';
import { doc, getDoc } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

const formConsulta = document.querySelector('#formConsulta');
const resultadoDiv = document.querySelector('#resultado-consulta');

formConsulta.addEventListener('submit', async (e) => {
    e.preventDefault();

    const matricula = document.querySelector('#matricula-input').value;

    try {
        // Buscamos el documento del alumno por su matrícula en Firestore
        const docRef = doc(db, "alumnos", matricula);
        const docSnap = await getDoc(docRef);

        if (docSnap.exists()) {
            const datos = docSnap.data();
            
            // Mostrar el contenedor de resultados
            resultadoDiv.style.display = 'block';
            
            // Llenar los datos del alumno
            document.querySelector('#nombre-alumno').innerText = `Alumno: ${datos.nombre} ${datos.apellido_paterno}`;
            document.querySelector('#horas-texto').innerText = `Horas Acumuladas: ${datos.horas_acumuladas} / 150`;

            // Lógica de validación de constancia (150 horas)
            const estatusElt = document.querySelector('#estatus-constancia');
            if (datos.horas_acumuladas >= 150) {
                estatusElt.innerText = "✓ Constancia Habilitada para impresión";
                estatusElt.style.color = "#166534"; // Verde éxito
            } else {
                const faltantes = 150 - datos.horas_acumuladas;
                estatusElt.innerText = `⚠ Pendiente: Faltan ${faltantes} horas para liberar.`;
                estatusElt.style.color = "#854d0e"; // Ámbar aviso
            }

        } else {
            alert("Matrícula no encontrada en el sistema SQAP 2026. Verifica los datos o contacta a Control Escolar.");
            resultadoDiv.style.display = 'none';
        }

    } catch (error) {
        console.error("Error al consultar Firestore:", error);
        alert("Hubo un error en la conexión con la base de datos.");
    }
});