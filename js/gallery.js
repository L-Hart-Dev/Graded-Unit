const modal = document.getElementById("image-modal");
const modalImage = document.getElementById("img01");
const caption = document.getElementById("caption");
const closeButton = modal ? modal.querySelector(".close") : null;
const triggers = document.querySelectorAll(".modal-trigger");

if (modal && modalImage && caption && closeButton && triggers.length > 0) {
  const openModal = (image) => {
    modal.style.display = "block";
    modal.setAttribute("aria-hidden", "false");
    modalImage.src = image.dataset.fullsizeSrc || image.src;
    modalImage.alt = image.alt;
    caption.textContent = image.alt;
  };

  const closeModal = () => {
    modal.style.display = "none";
    modal.setAttribute("aria-hidden", "true");
    modalImage.src = "";
    modalImage.alt = "";
    caption.textContent = "";
  };

  triggers.forEach((image) => {
    image.addEventListener("click", () => openModal(image));
    image.addEventListener("keydown", (event) => {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        openModal(image);
      }
    });
  });

  closeButton.addEventListener("click", closeModal);

  modal.addEventListener("click", (event) => {
    if (event.target === modal) {
      closeModal();
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && modal.style.display === "block") {
      closeModal();
    }
  });
}