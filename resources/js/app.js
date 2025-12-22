import './bootstrap';


// JS FOR REAL-TIME NOTIFICATIONS WITH LARAVEL ECHO AND PUSHER
// based on laravel integrations on gitlab

import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: "pusher",
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
    authEndpoint: '/broadcasting/auth',
    auth: {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    }
});

// Listen for bid notifications
if (window.userId) {
    window.Echo.private(`user.${window.userId}`).listen(".bid.placed", (e) => {
        console.log("Bid notification received:", e);

        // Show popup notification for 5 seconds
        showNotificationPopup(e.message);

        // Update notification list if on notifications page - reload to use Blade partial
        if (window.location.pathname.includes('/notifications')) {
            // Wait 1 second then refresh and highlight new notification
            setTimeout(() => {
                window.location.href = window.location.pathname + '?new=1';
            }, 1000);
        }
        
        // Highlight new notifications after page reload
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('new') === '1') {
            const firstNotif = document.querySelector('.notification-item:first-of-type');
            if (firstNotif) {
                firstNotif.classList.remove('bg-white');
                firstNotif.classList.add('bg-blue-50', 'border-l-4', 'border-blue-500');
                
                window.history.replaceState({}, '', window.location.pathname);
            }
        }
    });

    window.Echo.private(`user.${window.userId}`).listen(".auction.winned", (e) => {
        console.log("Auction win notification received:", e);
        showNotificationPopup(e.message);
        if (window.location.pathname.includes('/notifications')) {
            setTimeout(() => {
                window.location.href = window.location.pathname + '?new=1';
            }, 1000);
        }
    });

    window.Echo.private(`user.${window.userId}`).listen(".review.created", (e) => {
        console.log("Review notification received:", e);
        showNotificationPopup(e.message);
        if (window.location.pathname.includes('/notifications')) {
            setTimeout(() => {
                window.location.href = window.location.pathname + '?new=1';
            }, 1000);
        }
    });

    window.Echo.private(`user.${window.userId}`).listen(".auction.ended", (e) => {
        console.log("Auction ended notification received:", e);
        showNotificationPopup(e.message);
        if (window.location.pathname.includes('/notifications')) {
            setTimeout(() => {
                window.location.href = window.location.pathname + '?new=1';
            }, 1000);
        }
    });

    window.Echo.private(`user.${window.userId}`).listen(".auction.endingsoon", (e) => {
        console.log("Auction ending soon notification received:", e);
        showNotificationPopup(e.message);
        if (window.location.pathname.includes('/notifications')) {
            setTimeout(() => {
                window.location.href = window.location.pathname + '?new=1';
            }, 1000);
        }
    });

    window.Echo.private(`user.${window.userId}`).listen(".auction.canceled", (e) => {
        console.log("Auction canceled notification received:", e);
        showNotificationPopup(e.message);
        if (window.location.pathname.includes('/notifications')) {
            setTimeout(() => {
                window.location.href = window.location.pathname + '?new=1';
            }, 1000);
        }
    });

    window.Echo.private(`user.${window.userId}`).listen(".auction.followed", (e) => {
        console.log("Auction followed notification received:", e);
        showNotificationPopup(e.message);
        if (window.location.pathname.includes('/notifications')) {
            setTimeout(() => {
                window.location.href = window.location.pathname + '?new=1';
            }, 1000);
        }
    });

    window.Echo.private(`user.${window.userId}`).listen(".user.blocked", (e) => {
        console.log("Account Status notification received:", e);
        showNotificationPopup(e.message);
        if (window.location.pathname.includes('/notifications')) {
            setTimeout(() => {
                window.location.href = window.location.pathname + '?new=1';
            }, 1000);
        }
    });

    window.Echo.private(`user.${window.userId}`).listen(".user.unblocked", (e) => {
        console.log("Account Status notification received:", e);
        showNotificationPopup(e.message);
        if (window.location.pathname.includes('/notifications')) {
            setTimeout(() => {
                window.location.href = window.location.pathname + '?new=1';
            }, 1000);
        }
    });

}

// Function to show popup notification
function showNotificationPopup(message) {
    // Remove existing popup if any
    const existing = document.getElementById('notification-popup');
    if (existing) existing.remove();

    // Create popup
    const popup = document.createElement('div');
    popup.id = 'notification-popup';
    popup.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #B8954B;
        color: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 9999;
        max-width: 400px;
        animation: slideIn 0.3s ease-out;
    `;
    popup.innerHTML = `
        <div style="font-weight: bold; margin-bottom: 5px;">🔔 New Notification</div>
        <div>${message}</div>
    `;

    // Add animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(400px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(400px); opacity: 0; }
        }
    `;
    document.head.appendChild(style);

    document.body.appendChild(popup);

    // Remove after 5 seconds
    setTimeout(() => {
        popup.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => popup.remove(), 300);
    }, 5000);
}
