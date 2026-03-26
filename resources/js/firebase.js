import { initializeApp } from "firebase/app";
import { getMessaging, getToken, onMessage } from "firebase/messaging";

const firebaseConfig = {
    apiKey: "AIzaSyCNcXEL6f2ma-LD4F_sseQ_9aA2njXR-Ps",
    authDomain: "first-firebase-f0773.firebaseapp.com",
    projectId: "first-firebase-f0773",
    messagingSenderId: "34005589269",
    appId: "1:34005589269:web:fea8c1912ffe7542b71d1c",
};

const app = initializeApp(firebaseConfig);
const messaging = getMessaging(app);

export { messaging, getToken, onMessage };
