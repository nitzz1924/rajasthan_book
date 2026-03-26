importScripts(
    "https://www.gstatic.com/firebasejs/10.0.0/firebase-app-compat.js",
);
importScripts(
    "https://www.gstatic.com/firebasejs/10.0.0/firebase-messaging-compat.js",
);

firebase.initializeApp({
    apiKey: "AIzaSyCNcXEL6f2ma-LD4F_sseQ_9aA2njXR-Ps",
    authDomain: "first-firebase-f0773.firebaseapp.com",
    projectId: "first-firebase-f0773",
    messagingSenderId: "34005589269",
    appId: "1:34005589269:web:fea8c1912ffe7542b71d1c",
});

const messaging = firebase.messaging();

messaging.onBackgroundMessage(function (payload) {
    self.registration.showNotification(payload.notification.title, {
        body: payload.notification.body,
        icon: "/icon.png",
    });
});
