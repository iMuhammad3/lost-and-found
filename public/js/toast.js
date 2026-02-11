
const container = document.getElementById("toast-container");

function createToast(message, type = "success") {
    const toast = document.createElement("div");

    toast.style.background = type === "success" ? "#2ecc71" : "#e74c3c";
    toast.style.color = "white";
    toast.style.padding = "5px 10px";
    toast.style.borderRadius = "6px";
    toast.style.minWidth = "300px";
    toast.style.display = "flex";
    toast.style.justifyContent = "space-between";
    toast.style.alignItems = "center";
    toast.style.boxShadow = "0 5px 10px rgba(0,0,0,0.2)";
    toast.style.animation = "slideDown 0.4s ease";

    toast.innerHTML = `
        <span>${message}</span>
        <button style="
            background:none;
            border:none;
            color:white;
            font-size:18px;
            cursor:pointer;
        ">×</button>
    `;

    const closeBtn = toast.querySelector("button");
    closeBtn.onclick = () => removeToast(toast);

    container.appendChild(toast);

    setTimeout(() => {
        removeToast(toast);
    }, 4000);
}

function removeToast(toast) {
    toast.style.opacity = "0";
    toast.style.transform = "translateY(-20px)";
    toast.style.transition = "0.4s";

    setTimeout(() => {
        toast.remove();
    }, 400);
}

// Load Laravel messages
if (window.toastMessages) {
    window.toastMessages.forEach(t => {
        createToast(t.message, t.type);
    });
}

// Animation
const style = document.createElement("style");
style.innerHTML = `
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
`;
document.head.appendChild(style);
