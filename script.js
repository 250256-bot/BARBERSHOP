
import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.0/firebase-app.js";

import {
    getAuth,
    GoogleAuthProvider,
    signInWithPopup
} from "https://www.gstatic.com/firebasejs/11.6.0/firebase-auth.js";

// FIREBASE CONFIG
const firebaseConfig = {
    apiKey: "AIzaSyBC_HyoWSKQ6rqXvIfndat4U4JPDpH_Ljo",
    authDomain: "culinary-assistant-14837.firebaseapp.com",
    projectId: "culinary-assistant-14837",
    storageBucket: "culinary-assistant-14837.firebasestorage.app",
    messagingSenderId: "447089994122",
    appId: "1:447089994122:web:80c67a6e867596bc5e0073",
    measurementId: "G-Y7Q6JXWKCD"
};

// INITIALIZE FIREBASE
const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const provider = new GoogleAuthProvider();

provider.setCustomParameters({
    prompt: "select_account"
});

// КАЛЬКУЛЯТОР НЕСКОЛЬКИХ УСЛУГ
function calculatePrice() {
    const checkboxes = document.querySelectorAll(
        ".service-checkbox:checked"
    );

    const result = document.getElementById("priceResult");

    if (!result) return;

    if (checkboxes.length === 0) {
        result.textContent = "Выберите хотя бы одну услугу!";
        return;
    }

    let total = 0;
    let details = [];

    checkboxes.forEach(function (checkbox) {
        const name = checkbox.dataset.name;
        const price = Number(checkbox.dataset.price);

        total += price;

        details.push(
            name + " — " +
            price.toLocaleString("ru-RU") + " ₸"
        );
    });

    result.innerHTML = `
        <h3>Ваш выбранный комплекс:</h3>
        <p>${details.join("<br>")}</p>
        <h2>ИТОГО: ${total.toLocaleString("ru-RU")} ₸</h2>
    `;
}

// GOOGLE LOGIN
let loginInProgress = false;

async function googleLogin() {
    if (loginInProgress) return;

    loginInProgress = true;

    try {
        const result = await signInWithPopup(auth, provider);
        const idToken = await result.user.getIdToken();

        const response = await fetch("auth.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ idToken })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || "Ошибка серверной авторизации"
            );
        }

        alert("Добро пожаловать, " + data.name + "!");
        window.location.reload();

    } catch (error) {
        console.error("Google Login Error:", error);
        alert("Ошибка входа через Google: " + error.message);

    } finally {
        loginInProgress = false;
    }
}

// ДОСТУПНОСТЬ ФУНКЦИЙ ДЛЯ HTML
window.calculatePrice = calculatePrice;
window.googleLogin = googleLogin;

console.log("Firebase успешно подключён");
