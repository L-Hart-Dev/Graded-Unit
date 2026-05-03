  // Helper function to set up a modal
  function setupModal(btnId, modalId) {
    const modal = document.getElementById(modalId);
    const btn = document.getElementById(btnId);
    const closeSpan = modal.querySelector('.close');

    btn.onclick = () => modal.style.display = 'block';
    closeSpan.onclick = () => modal.style.display = 'none';
    
    // Click outside to close
    window.addEventListener('click', (event) => {
      if (event.target === modal) {
        modal.style.display = 'none';
      }
    });
  }

  // Initialize all modals
  setupModal('myBtn1', 'myModal1');
  setupModal('myBtn2', 'myModal2');
  setupModal('myBtn3', 'myModal3');
  setupModal('myBtn4', 'myModal4');
  setupModal('myBtn5', 'myModal5');
  setupModal('myBtn6', 'myModal6');
  setupModal('myBtn7', 'myModal7');
  setupModal('myBtn8', 'myModal8');
  setupModal('myBtn9', 'myModal9');
  setupModal('myBtn10', 'myModal10');
  setupModal('myBtn11', 'myModal11');
  setupModal('myBtn12', 'myModal12');