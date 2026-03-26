import "./bootstrap";
import { messaging, getToken, onMessage } from "./firebase";

// ✅ Register Service Worker (REQUIRED)
if ("serviceWorker" in navigator) {
    navigator.serviceWorker
        .register("/firebase-messaging-sw.js")
        .then((registration) => {
            console.log("✅ Service Worker registered:", registration);
        })
        .catch((err) => {
            console.error("❌ Service Worker registration failed:", err);
        });
}

// ✅ Ask permission & get token
async function requestPermission() {
    try {
        const permission = await Notification.requestPermission();

        if (permission === "granted") {
            console.log("✅ Notification permission granted");

            const token = await getToken(messaging, {
                vapidKey:
                    "BOjkduiawDAxkn25wZred0p0kDqE_fbNvSWtfKvIEqpa670uzyrHY_G9lVaPYo5vTBxyFvIALfjhyhkBSYlopTY",
            });

            if (token) {
                console.log("🔥 FCM Token:", token);
            } else {
                console.warn("⚠️ No token received");
            }
        } else {
            console.warn("❌ Notification permission denied");
        }
    } catch (error) {
        console.error("❌ Error getting permission/token:", error);
    }
}

// Call function
requestPermission();

// ✅ Foreground message listener
onMessage(messaging, (payload) => {
    console.log("📩 Message received:", payload);

    if (payload?.notification) {
        new Notification(payload.notification.title, {
            body: payload.notification.body,
            icon: "/icon.png",
        });
    }
});
