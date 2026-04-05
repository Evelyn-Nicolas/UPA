// firebase-config.js
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js";
import { getFirestore } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

const firebaseConfig = {
  apiKey: "AIzaSyDe2PotdSZqfP0uSSWj_80xAmARSGNZdpw",
  authDomain: "sistemadetalleres.firebaseapp.com",
  projectId: "sistemadetalleres",
  storageBucket: "sistemadetalleres.firebasestorage.app",
  messagingSenderId: "788138013576",
  appId: "1:788138013576:web:4dd5bbf07b04ab61a9003d",
  measurementId: "G-2MPBZR7NZK"
};

// Inicializar Firebase
const app = initializeApp(firebaseConfig);
// Exportar para usar en login.html y consulta.html
export const auth = getAuth(app);
export const db = getFirestore(app);