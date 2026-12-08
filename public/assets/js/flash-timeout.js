const flash = document.querySelector("#flash-msg");

if (flash) {
    setTimeout(() => {
        flash.remove();
    }, 5000);
}
