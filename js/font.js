let cont = document.getElementById("font-size");
function syncSlider(sliderId, size) {
    let slider = document.getElementById(sliderId);

    if (slider) {
        slider.value = parseInt(size, 10);
    }
}

function changeSizeByBtn(size, sliderId) {
    // Set value of the parameter as fontSize
    cont.style.fontSize = size;
    syncSlider(sliderId, size);
}
function changeSizeBySlider(sliderId) {
    let slider = document.getElementById(sliderId);

    if (!slider) {
        return;
    }

    // Set slider value as fontSize
    cont.style.fontSize = slider.value + "px";
}