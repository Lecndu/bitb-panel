export default class Form {
  #form = null;
  #apiCaller = null;
  #options = null;
  /**
   *
   * @param {*} form
   * @param {*} apiCaller
   * @param {{
   *  loading: boolean,
   *  afterSended: function(request),
   * }} options
   */
  constructor(
    form,
    apiCaller,
    options = {
      loading: false,
    }
  ) {
    this.#form = form;
    this.#apiCaller = apiCaller;
    this.#options = options;

    this.#registerChangeEvent();
    this.#registerSubmitEvent();
  }

  async #setErrors(errors) {
    for (const key in errors) {
      const error = errors[key];
      let inputName = key;

      if (inputName.includes(".")) inputName = inputName.split(".")[1];

      document.getElementById(inputName).classList.remove("border-yellow-500");
      document.getElementById(inputName).classList.add("border-red-500");

      document.getElementById(`${inputName}-error`).textContent = error;
    }
  }

  async #whenSubmitForm(event) {
    event.preventDefault();

    if (this.#form.classList.contains("disabled"))
      return console.info("Form(whenSubmit): Form is disabled");

    this.#form.classList.add("disabled");

    const submitButton = event.submitter;
    const submitButtonOldContent = submitButton.textContent;

    submitButton.innerHTML =
      "<i class='fa-solid fa-spinner text-xl animate-spin'></i>";

    const data = new FormData(this.#form);
    const request = await this.#apiCaller(data);

    if (!request.response.ok)
      if (request.data.errors) this.#setErrors(request.data.errors);

    if (request.data.redirect) window.location.href = request.data.redirect;

    this.#form.classList.remove("disabled");
    submitButton.innerHTML = submitButtonOldContent;

    if (this.#options.afterSended) this.#options.afterSended(request);
  }

  #whenChangeForm(event) {
    const input = event.target;

    if (!input) return console.info("Form(whenChange): Input is not found");

    const id = input.id;
    const error = document.getElementById(`${id}-error`);

    if (!error) return console.info("Form(whenChange): Error is not found");

    error.textContent = "";
    input.classList.remove("border-red-500");
  }

  #registerChangeEvent() {
    this.#form.addEventListener("change", this.#whenChangeForm.bind(this));
  }

  #registerSubmitEvent() {
    this.#form.addEventListener("submit", this.#whenSubmitForm.bind(this));
  }
}
