import Wordpress from "../../services/Wordpress.js";
import Form from "../../utils/Form.js";
import Modal from "../../utils/Modal.js";

function whenOpenInstallPopup(event) {
  const installButton = event.target;
  const dowloadURL = installButton.dataset.download;

  const wordpressDownload = document.getElementById("wordpress-download");
  wordpressDownload.value = dowloadURL;

  InstallWordpressModal.open().bind(InstallWordpressModal);
}

let InstallWordpressModal;
document.addEventListener("DOMContentLoaded", () => {
  const modalInstallWordpress = document.getElementById(
    "modal-install-wordpress"
  );

  const overlayElement = document.getElementById(
    "modal-install-wordpress-overlay"
  );

  InstallWordpressModal = new Modal(modalInstallWordpress, overlayElement);

  const btnsInstall = document.querySelectorAll("#btn-install");
  btnsInstall.forEach((btn) => {
    btn.addEventListener("click", whenOpenInstallPopup);
  });

  const btnClose = document.getElementById("btn-close-modal");
  btnClose.addEventListener(
    "click",
    InstallWordpressModal.close.bind(InstallWordpressModal)
  );

  const wordpressInstallForm = document.getElementById(
    "wordpress-install-form"
  );
  new Form(wordpressInstallForm, Wordpress.install, {
    loading: true,
  });
});
