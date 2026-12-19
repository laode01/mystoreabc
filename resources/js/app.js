import { HSStaticMethods } from "preline/non-auto";
import Swal from "sweetalert2";

window.HSStaticMethods = HSStaticMethods;
window.Swal = Swal;

const initPreline = () => {
    window.HSStaticMethods?.autoInit();
};

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initPreline);
} else {
    initPreline();
}

document.addEventListener("livewire:navigated", initPreline);

document.addEventListener("livewire:init", () => {
    Livewire.hook("morphed", () => {
        initPreline();
    });
});
