export default class Modal {
  #modalElement = null;
  #overlayElement = null;
  #closeModalElement = null;
  #options = {
    animation: true,
    overlay: true,
  };

  /**
   *
   * @param {HtmlElement} modal
   * @param {{
   * animation: boolean,
   * overlay: boolean,
   * }} options
   */
  constructor(
    modal = null,
    overlay = null,
    options = {
      animation: true,
      overlay: true,
    }
  ) {
    this.#modalElement = modal;

    this.#overlayElement = overlay;

    this.#closeModalElement = this.#modalElement.querySelector("#close-modal");

    this.#options = { ...this.#options, ...options };

    this.#events();
  }

  close(event) {
    this.#modalElement.classList.add("hidden");
    this.#overlayElement.classList.add("hidden");
  }

  open() {
    this.#modalElement.classList.remove("hidden");
    this.#overlayElement.classList.remove("hidden");
  }

  #events() {
    this.#closeModalElement.addEventListener("click", this.close.bind(this));
  }
}
